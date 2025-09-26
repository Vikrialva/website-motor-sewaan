@extends('layouts.app')

@section('title', 'Riwayat Sewa - Penyewa')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-history me-2"></i>Riwayat Sewa</h2>
                <div>
                    <a href="{{ route('renter.bookings') }}" class="btn btn-outline-primary me-2">
                        <i class="fas fa-calendar-check me-2"></i>Pesanan Aktif
                    </a>
                    <a href="{{ route('renter.dashboard') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- History List -->
    <div class="row">
        @forelse($bookings ?? [] as $booking)
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-motorcycle me-2"></i>
                            {{ $booking->motor->brand }} {{ $booking->motor->model ?? '' }}
                        </h6>
                        @if($booking->status == 'completed')
                            <span class="badge bg-success">Selesai</span>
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
                                <strong>Durasi:</strong><br>
                                {{ \Carbon\Carbon::parse($booking->start_date)->diffInDays(\Carbon\Carbon::parse($booking->end_date)) + 1 }} hari
                            </div>
                            <div class="col-6">
                                <strong>Total Biaya:</strong><br>
                                <span class="text-success fw-bold">
                                    Rp {{ number_format($booking->price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                        
                        @if($booking->payment)
                            <hr>
                            <div class="row">
                                <div class="col-12">
                                    <small class="text-muted">
                                        <i class="fas fa-credit-card me-1"></i>
                                        Dibayar via {{ ucfirst(str_replace('_', ' ', $booking->payment->method)) }} 
                                        pada {{ $booking->payment->paid_at ? $booking->payment->paid_at->format('d/m/Y H:i') : '-' }}
                                    </small>
                                </div>
                            </div>
                        @endif
                        
                        <hr>
                        <small class="text-muted">
                            <strong>Pemilik:</strong> {{ $booking->motor->owner->name ?? 'N/A' }}<br>
                            <strong>Plat Nomor:</strong> {{ $booking->motor->license_plate ?? $booking->motor->plate_number ?? 'N/A' }}
                        </small>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-history fa-3x text-muted mb-3"></i>
                    <h4>Belum Ada Riwayat</h4>
                    <p class="text-muted">Anda belum pernah menyelesaikan penyewaan motor.</p>
                    <a href="{{ route('renter.motors') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Mulai Sewa Motor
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
@endsection