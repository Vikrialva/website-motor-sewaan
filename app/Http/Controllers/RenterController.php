<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RevenueSharing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class RenterController extends Controller
{
    public function dashboard()
    {
        $renter = Auth::guard('renter')->user();
        $activeBookings = $renter->bookings()->with(['motor', 'returns'])->where('status', 'confirmed')->get();
        $totalBookings = $renter->bookings()->count();
        $completedBookings = $renter->bookings()->where('status', 'completed')->count();
        
        return view('renter.dashboard', compact('activeBookings', 'totalBookings', 'completedBookings'));
    }
    
    public function motors(Request $request)
    {
        $query = Motor::with(['rentalRate', 'owner'])
                     ->whereIn('status', ['verified', 'available']);
        
        // Filter by brand
        if ($request->filled('brand')) {
            $query->where('brand', 'like', '%' . $request->brand . '%');
        }
        
        // Filter by type_cc
        if ($request->filled('type_cc')) {
            $query->where('type_cc', $request->type_cc);
        }
        
        // Filter by price range
        if ($request->filled('max_price')) {
            $query->whereHas('rentalRate', function($q) use ($request) {
                $q->where('daily_rate', '<=', $request->max_price);
            });
        }
        
        $motors = $query->paginate(12);
        
        // Get unique brands and types for filter
        $brands = Motor::distinct()->pluck('brand');
        $types = Motor::distinct()->pluck('type_cc');
        
        return view('renter.motors.index', compact('motors', 'brands', 'types'));
    }
    
    public function createBooking(Request $request)
    {
        $request->validate([
            'motor_id' => 'required|exists:motors,id',
            'start_date' => 'required|date|after_or_equal:today',
            'duration_type' => 'required|in:daily,weekly,monthly',
            'duration' => 'required|integer|min:1'
        ]);
        
        $motor = Motor::with('rentalRate')->findOrFail($request->motor_id);
        
        if (!in_array($motor->status, ['verified', 'available'])) {
            return redirect()->back()->with('error', 'Motor tidak tersedia untuk disewa.');
        }
        
        if (!$motor->rentalRate) {
            return redirect()->back()->with('error', 'Tarif sewa untuk motor ini belum ditetapkan.');
        }
        
        // Calculate end date and price
        $startDate = Carbon::parse($request->start_date);
        $duration = (int) $request->duration; // Convert to integer
        
        switch ($request->duration_type) {
            case 'daily':
                $endDate = $startDate->copy()->addDays($duration - 1);
                $price = ($motor->rentalRate->daily_rate ?? 0) * $duration;
                break;
            case 'weekly':
                $endDate = $startDate->copy()->addWeeks($duration)->subDay();
                $price = ($motor->rentalRate->weekly_rate ?? 0) * $duration;
                break;
            case 'monthly':
                $endDate = $startDate->copy()->addMonths($duration)->subDay();
                $price = ($motor->rentalRate->monthly_rate ?? 0) * $duration;
                break;
            default:
                return redirect()->back()->with('error', 'Tipe durasi tidak valid.');
        }
        
        // Additional validation to prevent zero price
        if ($price <= 0) {
            return redirect()->back()->with('error', 'Tarif sewa tidak valid untuk tipe durasi yang dipilih.');
        }
        
        $booking = Booking::create([
            'renter_id' => Auth::guard('renter')->id(),
            'motor_id' => $motor->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration_type' => $request->duration_type,
            'price' => $price,
            'status' => 'pending'
        ]);
        
        // Update motor status
        $motor->update(['status' => 'rented']);
        
        return redirect()->route('renter.bookings')->with('success', 'Booking berhasil dibuat. Silakan lakukan pembayaran.');
    }
    
    public function bookings()
    {
        $renter = Auth::guard('renter')->user();
        
        if (!$renter) {
            return redirect()->route('renter.login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $bookings = $renter->bookings()
                       ->with(['motor', 'payment'])
                       ->latest()
                       ->paginate(10);
                       
        return view('renter.bookings.index', compact('bookings'));
    }
    
    public function history()
    {
        $renter = Auth::guard('renter')->user();
        
        if (!$renter) {
            return redirect()->route('renter.login')->with('error', 'Silakan login terlebih dahulu.');
        }
        
        $bookings = $renter->bookings()
                       ->with(['motor', 'payment'])
                       ->whereIn('status', ['completed', 'cancelled'])
                       ->latest()
                       ->paginate(15);
                       
        return view('renter.history', compact('bookings'));
    }
    
    public function storePayment(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'paid_amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);
        
        $booking = Booking::with('motor.owner')->where('id', $request->booking_id)
                         ->where('renter_id', Auth::guard('renter')->id())
                         ->firstOrFail();
        
        // Validasi jumlah pembayaran tidak boleh kurang dari tagihan
        if ($request->paid_amount < $booking->price) {
            return redirect()->back()->with('error', 'Jumlah pembayaran tidak boleh kurang dari total tagihan.');
        }
        
        // Validasi tidak boleh lebih dari 110% dari tagihan (toleransi 10%)
        if ($request->paid_amount > ($booking->price * 1.1)) {
            return redirect()->back()->with('error', 'Jumlah pembayaran terlalu tinggi. Maksimal 110% dari tagihan.');
        }
        
        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('payment-proofs', 'public');
        }
        
        // Create payment record
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->price, // Original amount
            'paid_amount' => $request->paid_amount, // Actual paid amount
            'method' => $request->payment_method,
            'proof' => $proofPath,
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        
        // Auto revenue sharing calculation based on paid amount
        $this->createRevenueSharing($booking, $request->paid_amount);
        
        return redirect()->route('renter.bookings')->with('success', 'Pembayaran berhasil dicatat. Sistem bagi hasil otomatis telah dibuat. Menunggu konfirmasi admin.');
    }
    
    /**
     * Create automatic revenue sharing
     */
    private function createRevenueSharing($booking, $paidAmount)
    {
        // Revenue sharing: 70% for owner, 30% for admin
        $ownerPercentage = 70;
        $adminPercentage = 30;
        
        $ownerShare = $paidAmount * ($ownerPercentage / 100);
        $adminShare = $paidAmount * ($adminPercentage / 100);
        
        RevenueSharing::create([
            'booking_id' => $booking->id,
            'owner_share' => $ownerShare,
            'admin_share' => $adminShare,
            'owner_percentage' => $ownerPercentage,
            'admin_percentage' => $adminPercentage,
            'settled_at' => now(), // Auto settled
        ]);
        
        return true;
    }

    // Pengembalian Motor Methods
    public function requestReturn(Request $request, Booking $booking)
    {
        // Validasi request
        $request->validate([
            'return_notes' => 'nullable|string|max:1000'
        ]);

        // Pastikan booking milik user yang sedang login
        if ($booking->renter_id !== Auth::guard('renter')->id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk mengembalikan booking ini.');
        }

        // Pastikan booking sedang aktif/rented
        if ($booking->status !== 'active') {
            return redirect()->back()->with('error', 'Motor ini tidak sedang dalam status disewa.');
        }

        // Cek apakah sudah ada request return yang pending
        $existingReturn = \App\Models\Returns::where('booking_id', $booking->id)
                                           ->where('status', 'pending')
                                           ->first();

        if ($existingReturn) {
            return redirect()->back()->with('error', 'Anda sudah memiliki permintaan pengembalian yang sedang menunggu konfirmasi.');
        }

        // Buat request pengembalian
        \App\Models\Returns::create([
            'booking_id' => $booking->id,
            'renter_id' => Auth::guard('renter')->id(),
            'motor_id' => $booking->motor_id,
            'requested_at' => now(),
            'status' => 'pending',
            'return_notes' => $request->return_notes
        ]);

        return redirect()->back()->with('success', 'Permintaan pengembalian motor berhasil dikirim. Menunggu konfirmasi admin.');
    }
}
