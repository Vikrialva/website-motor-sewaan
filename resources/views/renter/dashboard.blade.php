@extends('layouts.app')

@section('title', 'Dashboard Penyewa')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-primary mb-1 border-bottom pb-3">
                       Dashboard Penyewa
                    </h2>
                    <p class="text-muted mb-0">Selamat datang, <strong>{{ Auth::guard('renter')->user()->name }}</strong> ({{ Auth::guard('renter')->user()->email }})</p>
                </div>
                <div>
                    <a href="{{ route('renter.motors') }}" class="btn btn-primary me-2">
                        <i class="fas fa-search me-2"></i>Cari Motor
                    </a>
                    <a href="{{ route('renter.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                    </a>
                    <form id="logout-form" action="{{ route('renter.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $activeBookings->count() }}</h4>
                            <p class="mb-0">Sewa Aktif</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-key fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $completedBookings }}</h4>
                            <p class="mb-0">Sewa Selesai</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $totalBookings }}</h4>
                            <p class="mb-0">Total Booking</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-history fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Bookings -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Sewa Aktif</h5>
                    <a href="{{ route('renter.bookings') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if($activeBookings->count() > 0)
                        <div class="row">
                            @foreach($activeBookings as $booking)
                                <div class="col-md-6 mb-3">
                                    <div class="card border-primary">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div>
                                                    <h6 class="card-title">{{ $booking->motor->brand }} {{ $booking->motor->model ?? '' }} - {{ $booking->motor->type_cc ?? 'N/A' }}cc</h6>
                                                    <p class="card-text">
                                                        <small class="text-muted">{{ $booking->motor->license_plate ?? $booking->motor->plate_number ?? 'N/A' }}</small><br>
                                                        <strong>Periode:</strong> {{ $booking->start_date->format('d M Y') }} - {{ $booking->end_date->format('d M Y') }}<br>
                                                        <strong>Total:</strong> Rp {{ number_format($booking->price, 0, ',', '.') }}
                                                    </p>
                                                </div>
                                                @if($booking->motor->photo)
                                                    <img src="{{ Storage::url($booking->motor->photo) }}" alt="{{ $booking->motor->brand }}" 
                                                         class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                                @endif
                                            </div>
                                            <div class="mt-2">
                                                <span class="badge bg-success">Aktif</span>
                                                @if($booking->end_date->isToday())
                                                    <span class="badge bg-warning">Berakhir Hari Ini</span>
                                                @elseif($booking->end_date->isPast())
                                                    <span class="badge bg-danger">Terlambat</span>
                                                @endif
                                                
                                                @if($booking->returns)
                                                    @if($booking->returns->status === 'pending')
                                                        <span class="badge bg-warning">Menunggu Konfirmasi Pengembalian</span>
                                                    @elseif($booking->returns->status === 'confirmed')
                                                        <span class="badge bg-success">Pengembalian Dikonfirmasi</span>
                                                    @elseif($booking->returns->status === 'rejected')
                                                        <span class="badge bg-danger">Pengembalian Ditolak</span>
                                                    @endif
                                                @else
                                                    <button class="btn btn-sm btn-warning return-motor-btn" 
                                                            data-booking-id="{{ $booking->id }}"
                                                            data-motor-info="{{ $booking->motor->brand }} {{ $booking->motor->model }} - {{ $booking->motor->license_plate }}">
                                                        <i class="fas fa-undo me-1"></i>Kembalikan
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-motorcycle fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada sewa yang aktif</p>
                            <a href="{{ route('renter.motors') }}" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Mulai Cari Motor
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('renter.motors') }}" class="btn btn-outline-primary w-100 mb-2">
                                <i class="fas fa-search me-2"></i>Cari Motor
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('renter.bookings') }}" class="btn btn-outline-success w-100 mb-2">
                                <i class="fas fa-calendar-check me-2"></i>Booking Saya
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('renter.history') }}" class="btn btn-outline-info w-100 mb-2">
                                <i class="fas fa-history me-2"></i>Riwayat Sewa
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="#" class="btn btn-outline-warning w-100 mb-2">
                                <i class="fas fa-user-edit me-2"></i>Profil Saya
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pengembalian Motor -->
<div class="modal fade" id="returnMotorModal" tabindex="-1" aria-labelledby="returnMotorModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="returnMotorModalLabel">Kembalikan Motor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="returnMotorForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Anda akan mengembalikan motor: <strong id="motorInfo"></strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="return_notes" class="form-label">Catatan Pengembalian (Opsional)</label>
                        <textarea class="form-control" id="return_notes" name="return_notes" rows="3" 
                                  placeholder="Masukkan catatan mengenai kondisi motor atau informasi lainnya..."></textarea>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Setelah mengajukan pengembalian, Anda perlu menunggu konfirmasi dari admin.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane me-2"></i>Ajukan Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(document).ready(function() {
    let currentBookingId = null;
    
    console.log('Dashboard script loaded');
    console.log('jQuery version:', $.fn.jquery);
    console.log('Return buttons found:', $('.return-motor-btn').length);
    
    // Alternative event binding with document delegation
    $(document).on('click', '.return-motor-btn', function(e) {
        e.preventDefault();
        console.log('Return button clicked via delegation');
        
        currentBookingId = $(this).data('booking-id');
        const motorInfo = $(this).data('motor-info');
        
        console.log('Booking ID:', currentBookingId);
        console.log('Motor Info:', motorInfo);
        
        $('#motorInfo').text(motorInfo);
        $('#returnMotorModal').modal('show');
    });
    
    // Direct event binding (original)
    $('.return-motor-btn').click(function(e) {
        e.preventDefault();
        console.log('Return button clicked via direct binding');
        
        currentBookingId = $(this).data('booking-id');
        const motorInfo = $(this).data('motor-info');
        
        console.log('Booking ID:', currentBookingId);
        console.log('Motor Info:', motorInfo);
        
        $('#motorInfo').text(motorInfo);
        $('#returnMotorModal').modal('show');
    });
    
    // Vanilla JS fallback
    document.querySelectorAll('.return-motor-btn').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Return button clicked via vanilla JS');
            
            currentBookingId = this.getAttribute('data-booking-id');
            const motorInfo = this.getAttribute('data-motor-info');
            
            console.log('Booking ID (vanilla):', currentBookingId);
            console.log('Motor Info (vanilla):', motorInfo);
            
            document.getElementById('motorInfo').textContent = motorInfo;
            
            // Show modal using Bootstrap JS
            const modal = new bootstrap.Modal(document.getElementById('returnMotorModal'));
            modal.show();
        });
    });
    
    // Handle form submission
    $('#returnMotorForm').submit(function(e) {
        e.preventDefault();
        
        if (!currentBookingId) {
            alert('Terjadi kesalahan. Silakan refresh halaman dan coba lagi.');
            return;
        }
        
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.html();
        
        // Show loading state
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Memproses...');
        
        $.ajax({
            url: `/renter/returns/${currentBookingId}`,
            method: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                return_notes: $('#return_notes').val()
            },
            success: function(response) {
                if (response.success) {
                    $('#returnMotorModal').modal('hide');
                    
                    // Show success message
                    $('body').prepend(`
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>${response.message}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    `);
                    
                    // Reload page after 2 seconds
                    setTimeout(function() {
                        location.reload();
                    }, 2000);
                } else {
                    alert(response.message || 'Terjadi kesalahan saat mengajukan pengembalian.');
                }
            },
            error: function(xhr) {
                console.log('AJAX Error:', xhr);
                console.log('Status:', xhr.status);
                console.log('Response:', xhr.responseText);
                
                let message = 'Terjadi kesalahan saat mengajukan pengembalian.';
                
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                } else if (xhr.status === 404) {
                    message = 'Route tidak ditemukan. Periksa konfigurasi route.';
                } else if (xhr.status === 419) {
                    message = 'CSRF token expired. Silakan refresh halaman.';
                } else if (xhr.status === 500) {
                    message = 'Server error. Periksa log server.';
                }
                
                // Hide modal first
                $('#returnMotorModal').modal('hide');
                
                // Remove any stuck backdrop
                $('.modal-backdrop').remove();
                $('body').removeClass('modal-open');
                
                // Show error alert
                alert(message);
            },
            complete: function() {
                // Reset button state
                submitBtn.prop('disabled', false).html(originalText);
            }
        });
    });
    
    // Reset form when modal is hidden
    $('#returnMotorModal').on('hidden.bs.modal', function() {
        $('#returnMotorForm')[0].reset();
        currentBookingId = null;
        
        // Force remove backdrop if stuck
        setTimeout(function() {
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        }, 100);
    });
});
</script>
@endsection