<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motor;
use App\Models\Returns;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReturnController extends Controller
{
    /**
     * Request pengembalian motor dari penyewa
     */
    public function requestReturn(Request $request, Booking $booking)
    {
        $currentUserId = Auth::guard('renter')->id() ?? Auth::id();
        
        Log::info('RequestReturn called', [
            'booking_id' => $booking->id, 
            'user_id' => $currentUserId,
            'auth_id' => Auth::id(),
            'renter_guard_id' => Auth::guard('renter')->id(),
            'booking_status' => $booking->status,
            'renter_id' => $booking->renter_id
        ]);
        
        try {
            // Load relasi yang diperlukan
            $booking->load(['motor', 'returns']);
            
            Log::info('Booking details', [
                'booking' => $booking->toArray(),
                'motor' => $booking->motor ? $booking->motor->toArray() : null,
                'returns' => $booking->returns ? $booking->returns->toArray() : null
            ]);
            
            // Cek apakah user adalah penyewa dari booking ini
            // Debug info untuk multi-guard authentication
            Log::info('Auth debug info', [
                'default_guard' => Auth::id(),
                'renter_guard' => Auth::guard('renter')->id(),
                'admin_guard' => Auth::guard('admin')->id(),
                'owner_guard' => Auth::guard('owner')->id(),
                'current_guard' => Auth::getDefaultDriver(),
                'booking_renter_id' => $booking->renter_id
            ]);
            
            if ($booking->renter_id !== $currentUserId) {
                Log::warning('Access denied - wrong user', [
                    'booking_renter_id' => $booking->renter_id,
                    'current_user_id' => $currentUserId,
                    'auth_id' => Auth::id(),
                    'renter_guard_id' => Auth::guard('renter')->id()
                ]);
                return response()->json([
                    'success' => false,
                    'message' => "Debug: Booking renter_id={$booking->renter_id}, Current user_id={$currentUserId}, Auth::id()=" . Auth::id()
                ], 403);
            }
            
            // Cek status booking
            if (!in_array($booking->status, ['confirmed', 'active'])) {
                Log::warning('Invalid booking status', [
                    'current_status' => $booking->status,
                    'allowed_statuses' => ['confirmed', 'active']
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Booking ini belum dapat dikembalikan. Status saat ini: ' . $booking->status
                ], 400);
            }

            // Cek apakah sudah ada request return
            if ($booking->returns) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permintaan pengembalian sudah pernah dibuat untuk booking ini.'
                ], 400);
            }

            $validated = $request->validate([
                'return_notes' => 'nullable|string|max:500'
            ]);

            DB::beginTransaction();

            // Buat record pengembalian
            $return = Returns::create([
                'booking_id' => $booking->id,
                'renter_id' => $currentUserId,
                'motor_id' => $booking->motor_id,
                'requested_at' => now(),
                'status' => 'pending',
                'return_notes' => $validated['return_notes'] ?? null
            ]);

            // Update status motor menjadi 'return_requested'
            $booking->motor->update(['status' => 'return_requested']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Permintaan pengembalian berhasil dibuat. Menunggu konfirmasi admin.',
                'return_id' => $return->id
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('RequestReturn error', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat membuat permintaan pengembalian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Konfirmasi pengembalian oleh admin
     */
    public function confirmReturn(Request $request, $returnId)
    {
        try {
            $return = Returns::with(['booking', 'motor', 'renter'])
                ->findOrFail($returnId);

            if ($return->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Pengembalian ini sudah diproses sebelumnya.'
                ], 400);
            }

            $validated = $request->validate([
                'admin_notes' => 'nullable|string|max:500',
                'action' => 'required|in:approve,reject'
            ]);

            DB::beginTransaction();

            if ($validated['action'] === 'approve') {
                // Approve pengembalian
                $return->update([
                    'status' => 'confirmed',
                    'returned_at' => now(),
                    'admin_notes' => $validated['admin_notes'] ?? null,
                    'confirmed_by' => Auth::id()
                ]);

                // Update status motor menjadi 'available'
                $return->motor->update(['status' => 'available']);

                // Update booking status menjadi 'completed' 
                $return->booking->update(['status' => 'completed']);

                $message = 'Pengembalian motor berhasil dikonfirmasi.';
            } else {
                // Reject pengembalian
                $return->update([
                    'status' => 'rejected',
                    'admin_notes' => $validated['admin_notes'] ?? 'Pengembalian ditolak oleh admin.',
                    'confirmed_by' => Auth::id()
                ]);

                // Kembalikan status motor ke 'rented'
                $return->motor->update(['status' => 'rented']);

                $message = 'Pengembalian motor ditolak.';
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $message
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat memproses pengembalian.'
            ], 500);
        }
    }

    /**
     * Daftar pengembalian untuk admin
     */
    public function adminIndex(Request $request)
    {
        $query = Returns::with(['booking', 'motor', 'renter', 'confirmedBy']);
        
        // Filter by status if provided
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $returns = $query->orderBy('requested_at', 'desc')
                        ->paginate(15);

        return view('admin.returns.index', compact('returns'));
    }

    /**
     * Detail pengembalian untuk admin
     */
    public function adminShow($returnId)
    {
        $return = Returns::with(['booking', 'motor', 'renter', 'confirmedBy'])
            ->findOrFail($returnId);

        return view('admin.returns.show', compact('return'));
    }

    /**
     * Daftar pengembalian untuk penyewa
     */
    public function renterIndex()
    {
        $returns = Returns::with(['booking', 'motor', 'confirmedBy'])
            ->where('renter_id', Auth::id())
            ->orderBy('requested_at', 'desc')
            ->get();

        return view('renter.returns.index', compact('returns'));
    }
}