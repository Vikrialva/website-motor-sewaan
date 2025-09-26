<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\RevenueSharing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class OwnerController extends Controller
{
    //fungsi dasboard pemilik
    public function dashboard()
    {
        $owner = Auth::guard('owner')->user();
        $motors = $owner->ownedMotors()->with('rentalRate')->get();
        
        $stats = [
            'total_motors' => $motors->count(),
            'verified_motors' => $motors->where('status', 'verified')->count(),
            'rented_motors' => $motors->where('status', 'rented')->count(),
            'pending_motors' => $motors->where('status', 'pending')->count(),
        ];
        
        // Total revenue this month - dengan error handling
        $totalRevenue = 0;
        try {
            $totalRevenue = RevenueSharing::whereHas('booking.motor', function($query) {
                $query->where('owner_id', Auth::guard('owner')->id());
            })->whereMonth('created_at', now()->month)->sum('owner_share') ?? 0;
        } catch (\Exception $e) {
            // Jika tabel belum ada atau error lain, set ke 0
            $totalRevenue = 0;
        }
        
        return view('owner.dashboard', compact('motors', 'stats', 'totalRevenue'));
    }
    
    public function motors()
    {
        $motors = Auth::guard('owner')->user()->ownedMotors()->with('rentalRate')->paginate(10);
        return view('owner.motors.index', compact('motors'));
    }
    
    public function createMotor()
    {
        return view('owner.motors.create');
    }
    
    public function storeMotor(Request $request)
    {
        // validasi input data motor
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:2000|max:' . date('Y'),
            'type_cc' => 'required|in:100,125,150',
            'license_plate' => 'required|string|unique:motors,license_plate',
            'base_price' => 'required|numeric|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,jpeg,png,jpg|max:5120',
        ]);
        // handle upload photo dan dokumen
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('motors', 'public');
        }

        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $key => $file) {
                $documents[$key] = $file->store('motor-documents', 'public');
            }
        }
        // simpan data motor
        try {
            $motorData = [
                'owner_id' => Auth::guard('owner')->id(),
                'brand' => trim($request->brand),
                'model' => trim($request->model),
                'year' => (int) $request->year,
                'type_cc' => $request->type_cc,
                'license_plate' => strtoupper(trim($request->license_plate)),
                'base_price' => (float) $request->base_price,
                'photo' => $photoPath,
                'documents' => empty($documents) ? null : $documents,
                'status' => 'pending'
            ];
            
            Motor::create($motorData);

            return redirect()->route('owner.motors')->with('success', 'Motor berhasil didaftarkan. Menunggu verifikasi admin.');
            
        } catch (\Exception $e) {
            // Log error untuk debugging
            Log::error('Motor creation failed', [
                'user_id' => Auth::guard('owner')->id(),
                'error' => $e->getMessage(),
                'data' => [
                    'brand' => $request->brand,
                    'model' => $request->model,
                    'year' => $request->year,
                    'type_cc' => $request->type_cc,
                    'license_plate' => $request->license_plate,
                    'base_price' => $request->base_price,
                    'status' => 'pending'
                ]
            ]);
            
            return redirect()->back()->withInput()->withErrors([
                'error' => 'Gagal menyimpan data motor: ' . $e->getMessage()
            ]);
        }
    }
    
    public function revenue()
    {
        // daftar revenue sharing dengan error handling
        try {
            $revenues = RevenueSharing::whereHas('booking.motor', function($query) {
                $query->where('owner_id', Auth::guard('owner')->id());
            })->with(['booking.motor', 'booking.renter'])->paginate(15);
            
            $totalRevenue = $revenues->sum('owner_share') ?? 0;
        } catch (\Exception $e) {
            // Jika tabel belum ada, buat collection kosong
            $revenues = collect();
            $totalRevenue = 0;
        }
        
        return view('owner.revenue', compact('revenues', 'totalRevenue'));
    }
}
