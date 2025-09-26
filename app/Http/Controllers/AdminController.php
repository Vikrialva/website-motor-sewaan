<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Booking;
use App\Models\RentalRate;
use App\Models\RevenueSharing;
use App\Models\Returns;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    public function dashboard()
    // dashboard dengan stats lainnya
    {
        $stats = [
            'total_motors' => Motor::count(),
            'pending_motors' => Motor::where('status', 'pending')->count(),
            'verified_motors' => Motor::where('status', 'verified')->count(),
            'active_bookings' => Booking::where('status', 'active')->count(),
            'total_users' => User::count(),
            'total_revenue' => RevenueSharing::sum('admin_share'),
        ];
        
        $recentMotors = Motor::with('owner')->where('status', 'pending')->latest()->take(5)->get();
        $recentBookings = Booking::with(['motor', 'renter'])->where('status', 'pending')->latest()->take(5)->get();
        $users = User::where('role', '!=', 'admin')->latest()->get();
        
        return view('admin.dashboard', compact('stats', 'recentMotors', 'recentBookings', 'users'));
    }
    
    public function motors()
    // list ssemua motor dengan pagination dan filter berdasarkan status
    {
        $motors = Motor::with(['owner', 'rentalRate', 'returns' => function($query) {
                        $query->where('status', 'pending')->latest();
                    }])
                      ->when(request('status'), function($query, $status) {
                          return $query->where('status', $status);
                      })
                      ->paginate(15);
        
        return view('admin.motors.index', compact('motors'));
    }
    
    public function showMotor(Motor $motor)
    {
        // detail motor dengan info pemilik, harga sewa, dan booking terkait
        $motor->load(['owner', 'rentalRate', 'bookings' => function($query) {
            $query->with(['renter', 'payment'])->latest();
        }]);
        
        return view('admin.motors.show', compact('motor'));
    }
    
    public function verifyMotor(Motor $motor, Request $request)
    {
        // validasi input harga sewa
        $request->validate([
            'daily_rate' => 'required|numeric|min:0',
            'weekly_rate' => 'required|numeric|min:0',
            'monthly_rate' => 'required|numeric|min:0',
        ]);
        
        $motor->update(['status' => 'verified']);
        
        RentalRate::updateOrCreate(
            ['motor_id' => $motor->id],
            [
                'daily_rate' => $request->daily_rate,
                'weekly_rate' => $request->weekly_rate,
                'monthly_rate' => $request->monthly_rate,
            ]
        );
        
        return redirect()->back()->with('success', 'Motor berhasil diverifikasi dan harga sewa telah ditetapkan.');
    }
    
    public function rejectMotor(Motor $motor, Request $request)
    {
        // validasi input alasan penolakan
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);
        
        $motor->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);
        
        return redirect()->back()->with('success', 'Motor berhasil ditolak.');
    }
    
    public function bookings()
    {
        // list semua booking dengan filter status dan pagination
        $bookings = Booking::with(['motor', 'renter', 'payment'])
                          ->when(request('status'), function($query, $status) {
                              return $query->where('status', $status);
                          })
                          ->latest()
                          ->paginate(15);
                          
        return view('admin.bookings.index', compact('bookings'));
    }
    
    public function confirmBooking(Booking $booking)
    {

        // fungsi buat confirm booking, bikin revenue sharing
        if ($booking->status === 'pending' && $booking->payment && $booking->payment->status === 'paid') {
            $booking->update(['status' => 'confirmed']);
            $booking->motor->update(['status' => 'rented']);
            
            // buat revenue sharing
            $totalAmount = $booking->price;
            $ownerShare = $totalAmount * 0.70; // 70% for owner
            $adminShare = $totalAmount * 0.30;  // 30% for admin
            
            RevenueSharing::create([
                'booking_id' => $booking->id,
                'owner_share' => $ownerShare,
                'admin_share' => $adminShare,
                'owner_percentage' => 70,
                'admin_percentage' => 30,
            ]);
            
            return redirect()->back()->with('success', 'Booking berhasil dikonfirmasi.');
        }
        
        return redirect()->back()->with('error', 'Booking tidak dapat dikonfirmasi. Pastikan pembayaran sudah lunas.');
    }
    
    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', now()->subMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Statistik umum
        $stats = [
            'total_bookings' => Booking::whereBetween('created_at', [$startDate, $endDate])->count(),
            'total_revenue' => RevenueSharing::whereBetween('created_at', [$startDate, $endDate])->sum('admin_share'),
            'active_motors' => Motor::where('status', 'verified')->count(),
            'total_users' => User::where('role', '!=', 'admin')->count(),
        ];

        // Motor terpopuler - ambil semua motor dengan booking count dalam periode
        $topMotors = Motor::withCount(['bookings' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->having('bookings_count', '>', 0)
            ->orderBy('bookings_count', 'desc')
            ->take(5)
            ->get();

        // Jika tidak ada motor dengan booking dalam periode, ambil motor terpopuler sepanjang masa
        if ($topMotors->isEmpty()) {
            $topMotors = Motor::withCount('bookings')
                ->having('bookings_count', '>', 0)
                ->orderBy('bookings_count', 'desc')
                ->take(5)
                ->get();
        }

        // Data untuk grafik booking bulanan
        $bookingChart = $this->getBookingChartData($startDate, $endDate);
        
        // Data untuk grafik pendapatan bulanan  
        $revenueChart = $this->getRevenueChartData($startDate, $endDate);

        // Data untuk grafik status booking
        $statusChart = $this->getStatusChartData($startDate, $endDate);

        // Booking terbaru - coba dalam periode, jika kosong ambil yang terbaru
        $recentBookings = Booking::with(['motor', 'renter'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->take(10)
            ->get();

        // Jika tidak ada booking dalam periode, ambil booking terbaru secara umum
        if ($recentBookings->isEmpty()) {
            $recentBookings = Booking::with(['motor', 'renter'])
                ->latest()
                ->take(10)
                ->get();
        }

        // Debug info
        Log::info('Reports data', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'stats' => $stats,
            'top_motors_count' => $topMotors->count(),
            'recent_bookings_count' => $recentBookings->count(),
            'all_bookings_count' => Booking::count(),
            'all_motors_count' => Motor::count()
        ]);

        return view('admin.reports', compact(
            'stats', 
            'topMotors', 
            'bookingChart', 
            'revenueChart', 
            'statusChart', 
            'recentBookings'
        ));
    }

    public function editMotor(Motor $motor)
    {
        // Tampilkan form edit motor
        $motor->load(['owner', 'rentalRate']);
        return view('admin.motors.edit', compact('motor'));
    }

    public function updateMotor(Request $request, Motor $motor)
    {
        // Validasi input untuk update motor
        $request->validate([
            'brand' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'cc' => 'required|in:100,125,150',
            'license_plate' => 'nullable|string|max:20|unique:motors,license_plate,' . $motor->id,
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'daily_rate' => 'nullable|numeric|min:0',
            'weekly_rate' => 'nullable|numeric|min:0',
            'monthly_rate' => 'nullable|numeric|min:0',
        ]);

        // Update motor data
        $updateData = [
            'brand' => $request->brand,
            'model' => $request->model,
            'year' => $request->year,
            'type_cc' => $request->cc, // Use type_cc instead of cc
        ];

        // Only update license_plate if provided
        if ($request->filled('license_plate')) {
            $updateData['license_plate'] = $request->license_plate;
        }

        $motor->update($updateData);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($motor->photo && Storage::exists($motor->photo)) {
                Storage::delete($motor->photo);
            }
            
            $photoPath = $request->file('photo')->store('motor-photos', 'public');
            $motor->update(['photo' => $photoPath]);
        }

        // Update rental rates if provided
        if ($request->filled(['daily_rate', 'weekly_rate', 'monthly_rate'])) {
            $motor->rentalRate()->updateOrCreate(
                ['motor_id' => $motor->id],
                [
                    'daily_rate' => $request->daily_rate,
                    'weekly_rate' => $request->weekly_rate,
                    'monthly_rate' => $request->monthly_rate,
                ]
            );
        }

        return redirect()->route('admin.motors')
                        ->with('success', 'Motor berhasil diperbarui!');
    }

    public function updateStatus(Request $request, Motor $motor)
    {
        // Validasi status
        $request->validate([
            'status' => 'required|in:pending,verified,rejected,maintenance'
        ]);

        $motor->update(['status' => $request->status]);

        // Log activity atau notifikasi jika diperlukan
        $statusLabels = [
            'pending' => 'Menunggu Verifikasi',
            'verified' => 'Terverifikasi',
            'rejected' => 'Ditolak',
            'maintenance' => 'Maintenance'
        ];

        return redirect()->route('admin.motors')
                        ->with('success', "Status motor berhasil diubah menjadi: {$statusLabels[$request->status]}");
    }

    public function deleteMotor(Motor $motor)
    {
        try {
            // Check if motor has active bookings
            $activeBookings = $motor->bookings()->whereIn('status', ['pending', 'confirmed', 'active'])->count();
            
            if ($activeBookings > 0) {
                return redirect()->route('admin.motors')
                                ->with('error', 'Motor tidak dapat dihapus karena masih memiliki booking aktif.');
            }

            // Delete associated photo
            if ($motor->photo && Storage::exists($motor->photo)) {
                Storage::delete($motor->photo);
            }

            // Delete rental rate if exists
            if ($motor->rentalRate) {
                $motor->rentalRate->delete();
            }

            // Delete completed bookings and their related data
            $motor->bookings()->each(function ($booking) {
                // Delete payments if exists
                if ($booking->payment) {
                    $booking->payment->delete();
                }
                
                // Delete revenue sharing if exists
                if ($booking->revenueSharing) {
                    $booking->revenueSharing->delete();
                }
                
                // Delete booking
                $booking->delete();
            });

            // Finally delete the motor
            $motorName = $motor->brand . ($motor->model ? ' ' . $motor->model : '');
            $motor->delete();

            return redirect()->route('admin.motors')
                            ->with('success', "Motor {$motorName} berhasil dihapus!");

        } catch (\Exception $e) {
            return redirect()->route('admin.motors')
                            ->with('error', 'Terjadi kesalahan saat menghapus motor: ' . $e->getMessage());
        }
    }

    // Pengembalian Motor Methods
    public function returns()
    {
        $returns = \App\Models\Returns::with(['booking', 'renter', 'motor', 'confirmedBy'])
                                     ->orderBy('requested_at', 'desc')
                                     ->paginate(10);

        return view('admin.returns.index', compact('returns'));
    }

    public function confirmReturn(Request $request, \App\Models\Returns $return)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000',
            'action' => 'required|in:confirm,reject'
        ]);

        if ($return->status !== 'pending') {
            return redirect()->back()->with('error', 'Pengembalian ini sudah diproses sebelumnya.');
        }

        try {
            if ($request->action === 'confirm') {
                // Update status pengembalian
                $return->update([
                    'status' => 'confirmed',
                    'returned_at' => now(),
                    'admin_notes' => $request->admin_notes,
                    'confirmed_by' => Auth::guard('admin')->id()
                ]);

                // Update status booking menjadi completed
                $return->booking->update(['status' => 'completed']);

                // Update status motor kembali ke verified (tersedia untuk disewa lagi)
                $return->motor->update(['status' => 'verified']);

                return redirect()->back()->with('success', 'Pengembalian motor berhasil dikonfirmasi. Motor sekarang tersedia untuk disewa lagi.');

            } else { // reject
                $return->update([
                    'status' => 'rejected',
                    'admin_notes' => $request->admin_notes,
                    'confirmed_by' => Auth::guard('admin')->id()
                ]);

                return redirect()->back()->with('success', 'Pengembalian motor telah ditolak.');
            }

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Get return data for specific motor
     */
    public function getMotorReturn($motorId)
    {
        try {
            $motor = Motor::findOrFail($motorId);
            
            $return = Returns::where('motor_id', $motorId)
                            ->where('status', 'pending')
                            ->latest()
                            ->first();
            
            if (!$return) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada permintaan pengembalian yang pending untuk motor ini.'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'return_id' => $return->id,
                'motor_info' => $motor->brand . ' ' . $motor->model . ' - ' . $motor->license_plate,
                'return_notes' => $return->return_notes,
                'requested_at' => $return->requested_at->format('d M Y H:i')
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil data pengembalian.'
            ], 500);
        }
    }

    // ===== CRUD USERS =====
    
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'role' => 'required|in:admin,pemilik,penyewa',
            'password' => 'required|string|min:8|confirmed',
        ]);

        try {
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'password' => Hash::make($request->password),
                'email_verified_at' => now(),
            ]);

            return redirect()->route('admin.dashboard')->with('success', 'User berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal menambahkan user: ' . $e->getMessage());
        }
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,pemilik,penyewa',
            'password' => 'nullable|string|min:8',
        ]);

        try {
            $data = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return redirect()->route('admin.dashboard')->with('success', 'User berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal memperbarui user: ' . $e->getMessage());
        }
    }

    public function destroyUser(User $user)
    {
        try {
            // Cek jika user yang akan dihapus adalah admin yang sedang login
            if ($user->id === auth()->guard('admin')->id()) {
                return redirect()->route('admin.dashboard')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
            }

            // Cek jika user memiliki motor atau booking aktif
            $hasActiveMotors = Motor::where('owner_id', $user->id)->where('status', '!=', 'inactive')->exists();
            $hasActiveBookings = Booking::where('renter_id', $user->id)->whereIn('status', ['pending', 'active'])->exists();

            if ($hasActiveMotors || $hasActiveBookings) {
                return redirect()->route('admin.dashboard')->with('error', 'User tidak dapat dihapus karena masih memiliki motor atau booking aktif!');
            }

            $user->delete();

            return redirect()->route('admin.dashboard')->with('success', 'User berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    private function getBookingChartData($startDate, $endDate)
    {
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        
        $labels = [];
        $data = [];

        // Batasi maksimal 12 bulan untuk performa
        $monthCount = 0;
        while ($start->lte($end) && $monthCount < 12) {
            $labels[] = $start->format('M Y');
            $data[] = Booking::whereYear('created_at', $start->year)
                           ->whereMonth('created_at', $start->month)
                           ->count();
            $start->addMonth();
            $monthCount++;
        }

        // Jika tidak ada data, berikan data default
        if (empty($labels)) {
            $labels = [now()->format('M Y')];
            $data = [0];
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getRevenueChartData($startDate, $endDate)
    {
        $start = \Carbon\Carbon::parse($startDate);
        $end = \Carbon\Carbon::parse($endDate);
        
        $labels = [];
        $data = [];

        // Batasi maksimal 12 bulan untuk performa
        $monthCount = 0;
        while ($start->lte($end) && $monthCount < 12) {
            $labels[] = $start->format('M Y');
            $data[] = RevenueSharing::whereYear('created_at', $start->year)
                                   ->whereMonth('created_at', $start->month)
                                   ->sum('admin_share');
            $start->addMonth();
            $monthCount++;
        }

        // Jika tidak ada data, berikan data default
        if (empty($labels)) {
            $labels = [now()->format('M Y')];
            $data = [0];
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getStatusChartData($startDate, $endDate)
    {
        $statusCounts = Booking::whereBetween('created_at', [$startDate, $endDate])
                              ->selectRaw('status, COUNT(*) as count')
                              ->groupBy('status')
                              ->pluck('count', 'status')
                              ->toArray();

        $labels = [];
        $data = [];

        foreach (['active' => 'Aktif', 'pending' => 'Pending', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $status => $label) {
            if (isset($statusCounts[$status])) {
                $labels[] = $label;
                $data[] = $statusCounts[$status];
            }
        }

        // Jika tidak ada data dalam periode, ambil data umum
        if (empty($labels)) {
            $statusCounts = Booking::selectRaw('status, COUNT(*) as count')
                                  ->groupBy('status')
                                  ->pluck('count', 'status')
                                  ->toArray();
            
            foreach (['active' => 'Aktif', 'pending' => 'Pending', 'confirmed' => 'Dikonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $status => $label) {
                if (isset($statusCounts[$status])) {
                    $labels[] = $label;
                    $data[] = $statusCounts[$status];
                }
            }
        }

        // Jika masih tidak ada data, berikan data default
        if (empty($labels)) {
            $labels = ['Tidak Ada Data'];
            $data = [1];
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}
