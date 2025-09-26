@extends('layouts.app')

@section('title', 'Pesanan Saya - Penyewa')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Pesanan Saya</h2>
                <div>
                    <a href="{{ route('renter.motors') }}" class="btn btn-primary me-2">
                        <i class="fas fa-plus me-2"></i>Sewa Motor Lagi
                    </a>
                    <a href="{{ route('renter.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings List -->
    <div class="row">
        @forelse($bookings ?? [] as $booking)
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-motorcycle me-2"></i>
                            {{ $booking->motor->brand }} {{ $booking->motor->model ?? '' }}
                        </h6>
                        @if($booking->status == 'pending')
                            <span class="badge bg-warning">Menunggu Pembayaran</span>
                        @elseif($booking->status == 'confirmed')
                            <span class="badge bg-success">Dikonfirmasi</span>
                        @elseif($booking->status == 'active')
                            <span class="badge bg-info">Sedang Berjalan</span>
                        @elseif($booking->status == 'completed')
                            <span class="badge bg-primary">Selesai</span>
                        @elseif($booking->status == 'cancelled')
                            <span class="badge bg-danger">Dibatalkan</span>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-6">
                                <strong>Tanggal Mulai:</strong><br>
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d/m/Y') }}
                            </div>
                            <div class="col-6">
                                <strong>Tanggal Selesai:</strong><br>
                                {{ \Carbon\Carbon::parse($booking->end_date)->format('d/m/Y') }}
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <strong>Jenis Sewa:</strong><br>
                                @if($booking->duration_type == 'daily')
                                    Harian
                                @elseif($booking->duration_type == 'weekly')
                                    Mingguan
                                @elseif($booking->duration_type == 'monthly')
                                    Bulanan
                                @endif
                            </div>
                            <div class="col-6">
                                <strong>Total Biaya:</strong><br>
                                <span class="text-primary fw-bold">
                                    Rp {{ number_format($booking->price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                        
                        @if($booking->status == 'pending')
                            <hr>
                            <div class="d-grid">
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal{{ $booking->id }}">
                                    <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                                </button>
                            </div>
                        @endif
                        
                        @if($booking->payment)
                            <hr>
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Status Pembayaran: 
                                @if($booking->payment->status == 'paid')
                                    <span class="text-success">Lunas</span>
                                @elseif($booking->payment->status == 'pending')
                                    <span class="text-warning">Menunggu</span>
                                @else
                                    <span class="text-danger">{{ ucfirst($booking->payment->status) }}</span>
                                @endif
                            </small>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Payment Modal -->
            @if($booking->status == 'pending')
            <div class="modal fade" id="paymentModal{{ $booking->id }}" tabindex="-1" 
                 aria-labelledby="paymentModalLabel{{ $booking->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="paymentModalLabel{{ $booking->id }}">Pembayaran</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('renter.payment.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                                
                                <div class="alert alert-info">
                                    <strong>Detail Pembayaran:</strong><br>
                                    Motor: {{ $booking->motor->brand }} {{ $booking->motor->model ?? '' }}<br>
                                    Total Tagihan: <strong>Rp {{ number_format($booking->price, 0, ',', '.') }}</strong>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Jumlah Yang Dibayarkan <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="paid_amount" class="form-control" 
                                               value="{{ $booking->price }}" 
                                               min="1" 
                                               max="{{ $booking->price * 1.1 }}"
                                               placeholder="{{ number_format($booking->price, 0, ',', '.') }}" 
                                               required>
                                    </div>
                                    <div class="form-text">
                                        Masukkan jumlah uang yang Anda kirimkan/bayarkan. 
                                        <small class="text-muted">Min: Rp {{ number_format($booking->price, 0, ',', '.') }}</small>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Metode Pembayaran</label>
                                    <select name="payment_method" class="form-select" required>
                                        <option value="">Pilih metode pembayaran</option>
                                        <option value="transfer">Transfer Bank</option>
                                        <option value="cash">Tunai</option>
                                        <option value="e_wallet">E-Wallet (Dana/OVO/GoPay)</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Bukti Pembayaran</label>
                                    <input type="file" name="payment_proof" class="form-control" accept="image/*">
                                    <div class="form-text">Upload bukti pembayaran (opsional)</div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success">Konfirmasi Pembayaran</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            @endif
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h4>Belum Ada Pesanan</h4>
                    <p class="text-muted">Anda belum pernah menyewa motor.</p>
                    <a href="{{ route('renter.motors') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Cari Motor Sekarang
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($bookings) && $bookings->hasPages())
        <div class="d-flex justify-content-center">
            {{ $bookings->links() }}
        </div>
    @endif
</div>

<script>
// Pastikan modal berfungsi dengan benar
document.addEventListener('DOMContentLoaded', function() {
    // Initialize all modals
    var modalElements = document.querySelectorAll('.modal');
    modalElements.forEach(function(modalElement) {
        var modal = new bootstrap.Modal(modalElement);
    });
    
    // Handle modal show events
    modalElements.forEach(function(modalElement) {
        modalElement.addEventListener('show.bs.modal', function (event) {
            // Pastikan backdrop dan modal tampil dengan benar
            document.body.classList.add('modal-open');
        });
        
        modalElement.addEventListener('hidden.bs.modal', function (event) {
            // Clean up setelah modal ditutup
            document.body.classList.remove('modal-open');
            // Remove backdrop yang mungkin tertinggal
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => backdrop.remove());
        });
    });
});
</script>
@endsection