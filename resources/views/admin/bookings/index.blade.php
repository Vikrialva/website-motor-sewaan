@extends('layouts.adminbar')

@section('title', 'Kelola Booking - Admin')

@section('content')
<style>
.border-left-primary {
    border-left: 4px solid #4e73df !important;
}
.card {
    transition: all 0.15s ease-in-out;
}
.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important;
}
.text-sm {
    font-size: 0.875rem;
}
/* Comprehensive Modal fixes */
.modal {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    z-index: 1055 !important;
    display: none !important;
    width: 100% !important;
    height: 100% !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    outline: 0 !important;
}

.modal.show {
    display: block !important;
}

.modal-backdrop {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    z-index: 1050 !important;
    width: 100vw !important;
    height: 100vh !important;
    background-color: #000 !important;
}

.modal-backdrop.show {
    opacity: 0.5 !important;
}

.modal-dialog {
    position: relative !important;
    width: auto !important;
    margin: 0.5rem !important;
    pointer-events: none !important;
    z-index: 1056 !important;
}

.modal-dialog-centered {
    display: flex !important;
    align-items: center !important;
    min-height: calc(100% - 1rem) !important;
}

.modal-content {
    position: relative !important;
    display: flex !important;
    flex-direction: column !important;
    width: 100% !important;
    pointer-events: auto !important;
    background-color: #fff !important;
    background-clip: padding-box !important;
    border: 1px solid rgba(0,0,0,.2) !important;
    border-radius: 0.375rem !important;
    outline: 0 !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.modal-header {
    display: flex !important;
    flex-shrink: 0 !important;
    align-items: center !important;
    justify-content: space-between !important;
    padding: 1rem 1rem !important;
    border-bottom: 1px solid #dee2e6 !important;
    border-top-left-radius: calc(0.375rem - 1px) !important;
    border-top-right-radius: calc(0.375rem - 1px) !important;
    background-color: #f8f9fa !important;
}

.modal-body {
    position: relative !important;
    flex: 1 1 auto !important;
    padding: 1rem !important;
}

.modal-footer {
    display: flex !important;
    flex-shrink: 0 !important;
    flex-wrap: wrap !important;
    align-items: center !important;
    justify-content: flex-end !important;
    padding: 0.75rem !important;
    border-top: 1px solid #dee2e6 !important;
    border-bottom-right-radius: calc(0.375rem - 1px) !important;
    border-bottom-left-radius: calc(0.375rem - 1px) !important;
}

@media (min-width: 576px) {
    .modal-dialog {
        max-width: 500px !important;
        margin: 1.75rem auto !important;
    }
    .modal-dialog-centered {
        min-height: calc(100% - 3.5rem) !important;
    }
}

@media (min-width: 992px) {
    .modal-lg {
        max-width: 800px !important;
    }
}

/* Debug styles to ensure modal is visible */
.modal.show {
    display: block !important;
    opacity: 1 !important;
    visibility: visible !important;
}

.modal-dialog {
    transform: none !important;
    opacity: 1 !important;
}

/* Ensure modal appears above everything */
.modal {
    z-index: 9999 !important;
}

.modal-backdrop {
    z-index: 9998 !important;
}

/* Force modal content to be visible */
.modal-content {
    opacity: 1 !important;
    transform: none !important;
    visibility: visible !important;
}

/* Fix modal glitch - disable transitions and hover effects on modal elements */
.modal * {
    transition: none !important;
}

.modal .modal-dialog {
    transition: none !important;
    transform: none !important;
}

.modal .modal-content {
    transition: none !important;
    transform: none !important;
}

/* Disable hover effects when modal is open */
.modal-open .booking-card:hover {
    transform: none !important;
    box-shadow: none !important;
}

.modal-open * {
    transition: none !important;
}

/* Stable modal positioning */
.modal-dialog-centered {
    display: flex !important;
    align-items: center !important;
    min-height: calc(100% - 1rem) !important;
    transition: none !important;
}

/* Prevent modal content jumping */
.modal-body, .modal-header, .modal-footer {
    transition: none !important;
    transform: none !important;
}

/* Anti-glitch properties */
.modal, .modal *, .modal-dialog, .modal-content {
    will-change: auto !important;
    backface-visibility: hidden !important;
    perspective: 1000px !important;
    transform-style: preserve-3d !important;
}

/* Smooth modal appearance without glitch */
.modal.fade {
    transition: opacity 0.15s linear !important;
}

.modal.fade .modal-dialog {
    transition: none !important;
    transform: none !important;
}

/* Force GPU acceleration to prevent glitches */
.modal-content {
    will-change: auto !important;
    transform: translateZ(0) !important;
    backface-visibility: hidden !important;
}

/* Disable all animations when modal is showing */
.modal.show * {
    animation: none !important;
    transition: none !important;
}

/* Stop hover effects from triggering during modal */
.modal-backdrop ~ * .booking-card:hover {
    transform: none !important;
    box-shadow: none !important;
    transition: none !important;
}

/* Completely disable pointer events on background when modal is open */
.modal-open .container-fluid > *:not(.modal):not(.modal-backdrop) {
    pointer-events: none !important;
}

.modal-open .modal {
    pointer-events: auto !important;
}

.modal-open .modal-backdrop {
    pointer-events: auto !important;
}

/* Disable all hover states when modal is open */
.modal-open .booking-card,
.modal-open .btn,
.modal-open .card {
    transition: none !important;
    transform: none !important;
    box-shadow: none !important;
}

/* Prevent layout shifts */
.modal-dialog {
    margin-left: auto !important;
    margin-right: auto !important;
    position: relative !important;
}
</style>

<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Kelola Booking</h1>
    </div>

    <!-- Filter Status -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Filter Status</h6>
        </div>
        <div class="card-body">
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.bookings') }}" class="btn {{ request('status') ? 'btn-outline-primary' : 'btn-primary' }}">
                    Semua Booking
                </a>
                <a href="{{ route('admin.bookings', ['status' => 'pending']) }}" class="btn {{ request('status') == 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">
                    Menunggu Konfirmasi
                </a>
                <a href="{{ route('admin.bookings', ['status' => 'confirmed']) }}" class="btn {{ request('status') == 'confirmed' ? 'btn-success' : 'btn-outline-success' }}">
                    Dikonfirmasi
                </a>
                <a href="{{ route('admin.bookings', ['status' => 'active']) }}" class="btn {{ request('status') == 'active' ? 'btn-info' : 'btn-outline-info' }}">
                    Sedang Berjalan
                </a>
                <a href="{{ route('admin.bookings', ['status' => 'completed']) }}" class="btn {{ request('status') == 'completed' ? 'btn-secondary' : 'btn-outline-secondary' }}">
                    Selesai
                </a>
            </div>
        </div>
    </div>

    <!-- Daftar Booking -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 fw-bold text-primary">Daftar Booking</h6>
        </div>
        <div class="card-body">
            @if($bookings->count() > 0)
                <!-- Card Layout untuk tampilan yang lebih rapi -->
                <div class="row">
                    @foreach($bookings as $booking)
                    <div class="col-lg-6 col-xl-4 mb-4">
                        <div class="card h-100 border-left-primary">
                            <div class="card-header d-flex justify-content-between align-items-center py-2">
                                <h6 class="m-0">
                                    <i class="fas fa-calendar-check text-primary me-2"></i>
                                    Booking #{{ $booking->id }}
                                </h6>
                                @if($booking->status == 'pending')
                                    <span class="badge bg-warning">Menunggu</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                @elseif($booking->status == 'active')
                                    <span class="badge bg-info">Aktif</span>
                                @elseif($booking->status == 'completed')
                                    <span class="badge bg-secondary">Selesai</span>
                                @elseif($booking->status == 'cancelled')
                                    <span class="badge bg-danger">Dibatalkan</span>
                                @endif
                            </div>
                            <div class="card-body">
                                <!-- Penyewa Info -->
                                <div class="mb-3">
                                    <h6 class="text-primary mb-1">
                                        <i class="fas fa-user me-2"></i>{{ $booking->renter->name }}
                                    </h6>
                                    <small class="text-muted">{{ $booking->renter->email }}</small>
                                </div>

                                <!-- Motor Info -->
                                <div class="mb-3">
                                    <h6 class="mb-1">
                                        <i class="fas fa-motorcycle me-2"></i>
                                        {{ $booking->motor->brand }} {{ $booking->motor->model ?? '' }}
                                    </h6>
                                    <small class="text-muted">
                                        {{ $booking->motor->license_plate ?? $booking->motor->plate_number ?? 'N/A' }} • 
                                        Pemilik: {{ $booking->motor->owner->name }}
                                    </small>
                                </div>

                                <!-- Periode -->
                                <div class="mb-3">
                                    <h6 class="mb-1">
                                        <i class="fas fa-calendar me-2"></i>Periode Sewa
                                    </h6>
                                    <div class="text-sm">
                                        <strong>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</strong> 
                                        s/d 
                                        <strong>{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</strong>
                                    </div>
                                    <small class="text-muted">
                                        @if($booking->duration_type == 'daily')
                                            Sewa Harian
                                        @elseif($booking->duration_type == 'weekly')
                                            Sewa Mingguan
                                        @elseif($booking->duration_type == 'monthly')
                                            Sewa Bulanan
                                        @endif
                                    </small>
                                </div>

                                <!-- Total & Payment -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 text-success">Rp {{ number_format($booking->price, 0, ',', '.') }}</h6>
                                            <small class="text-muted">Total Biaya</small>
                                        </div>
                                        <div class="text-end">
                                            @if($booking->payment)
                                                @if($booking->payment->status == 'paid')
                                                    <span class="badge bg-success">Lunas</span><br>
                                                    <small class="text-muted">{{ ucfirst(str_replace('_', ' ', $booking->payment->method)) }}</small>
                                                @elseif($booking->payment->status == 'pending')
                                                    <span class="badge bg-warning">Menunggu</span>
                                                @else
                                                    <span class="badge bg-danger">{{ ucfirst($booking->payment->status) }}</span>
                                                @endif
                                            @else
                                                <span class="badge bg-secondary">Belum Bayar</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <button class="btn btn-sm btn-outline-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $booking->id }}">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </button>
                                
                                @if($booking->status == 'pending' && $booking->payment && $booking->payment->status == 'paid')
                                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#confirmModal{{ $booking->id }}">
                                        <i class="fas fa-check me-1"></i>Konfirmasi
                                    </button>
                                @endif
                                
                                @if($booking->status == 'active')
                                    <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#completeModal{{ $booking->id }}">
                                        <i class="fas fa-flag-checkered me-1"></i>Selesai
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>

                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $bookings->appends(request()->query())->links() }}
                </div>

                <!-- Modals - Loop through bookings again for modals -->
                @foreach($bookings as $booking)
                    <!-- Modal Konfirmasi -->
                    @if($booking->status == 'pending' && $booking->payment && $booking->payment->status == 'paid')
                    <div class="modal fade" id="confirmModal{{ $booking->id }}" tabindex="-1" 
                         aria-labelledby="confirmModalLabel{{ $booking->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('admin.bookings.confirm', $booking) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="confirmModalLabel{{ $booking->id }}">Konfirmasi Booking #{{ $booking->id }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Apakah Anda yakin ingin mengkonfirmasi booking ini?</p>
                                        <div class="alert alert-info">
                                            <h6 class="mb-2">Detail Booking:</h6>
                                            <div class="row">
                                                <div class="col-6">
                                                    <strong>Penyewa:</strong><br>{{ $booking->renter->name }}<br><br>
                                                    <strong>Motor:</strong><br>{{ $booking->motor->brand }} {{ $booking->motor->model ?? '' }}
                                                </div>
                                                <div class="col-6">
                                                    <strong>Total:</strong><br>Rp {{ number_format($booking->price, 0, ',', '.') }}<br><br>
                                                    <strong>Status Pembayaran:</strong><br><span class="badge bg-success">Lunas</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Ya, Konfirmasi</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Modal Detail -->
                    <div class="modal fade" id="detailModal{{ $booking->id }}" tabindex="-1" 
                         aria-labelledby="detailModalLabel{{ $booking->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="detailModalLabel{{ $booking->id }}">Detail Booking #{{ $booking->id }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-primary">Informasi Penyewa</h6>
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td width="40%"><strong>Nama:</strong></td>
                                                    <td>{{ $booking->renter->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Email:</strong></td>
                                                    <td>{{ $booking->renter->email }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Role:</strong></td>
                                                    <td><span class="badge bg-info">{{ ucfirst($booking->renter->role) }}</span></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-primary">Informasi Motor</h6>
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td width="40%"><strong>Brand/Model:</strong></td>
                                                    <td>{{ $booking->motor->brand }} {{ $booking->motor->model ?? '' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Plat Nomor:</strong></td>
                                                    <td>{{ $booking->motor->license_plate ?? $booking->motor->plate_number ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Pemilik:</strong></td>
                                                    <td>{{ $booking->motor->owner->name }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <h6 class="text-primary">Detail Booking</h6>
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td width="40%"><strong>Tanggal Mulai:</strong></td>
                                                    <td>{{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tanggal Selesai:</strong></td>
                                                    <td>{{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tipe Durasi:</strong></td>
                                                    <td>
                                                        <span class="badge bg-secondary">
                                                            @if($booking->duration_type == 'daily')
                                                                Harian
                                                            @elseif($booking->duration_type == 'weekly')
                                                                Mingguan
                                                            @elseif($booking->duration_type == 'monthly')
                                                                Bulanan
                                                            @endif
                                                        </span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Biaya:</strong></td>
                                                    <td><h6 class="text-success mb-0">Rp {{ number_format($booking->price, 0, ',', '.') }}</h6></td>
                                                </tr>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            @if($booking->payment)
                                            <h6 class="text-primary">Detail Pembayaran</h6>
                                            <table class="table table-sm table-borderless">
                                                <tr>
                                                    <td width="40%"><strong>Metode:</strong></td>
                                                    <td>{{ ucfirst(str_replace('_', ' ', $booking->payment->method)) }}</td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Status:</strong></td>
                                                    <td>
                                                        @if($booking->payment->status == 'paid')
                                                            <span class="badge bg-success">Lunas</span>
                                                        @else
                                                            <span class="badge bg-warning">{{ ucfirst($booking->payment->status) }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Tanggal Bayar:</strong></td>
                                                    <td>{{ $booking->payment->paid_at ? $booking->payment->paid_at->format('d M Y H:i') : '-' }}</td>
                                                </tr>
                                                @if($booking->payment->proof)
                                                <tr>
                                                    <td><strong>Bukti Bayar:</strong></td>
                                                    <td>
                                                        <a href="{{ Storage::url($booking->payment->proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                            <i class="fas fa-image me-1"></i>Lihat Bukti
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endif
                                            </table>
                                            @else
                                            <div class="alert alert-warning">
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                Belum ada data pembayaran
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada booking ditemukan</h5>
                    <p class="text-muted">
                        @if(request('status'))
                            Belum ada booking dengan status {{ request('status') }}
                        @else
                            Belum ada booking yang terdaftar di sistem
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
// Enhanced Modal Script with Fallbacks
(function() {
    'use strict';
    
    // Wait for DOM and ensure Bootstrap is loaded
    function initializeModals() {
        console.log('Initializing modal system...');
        
        // Check Bootstrap availability
        if (typeof bootstrap === 'undefined') {
            console.error('Bootstrap not available, trying jQuery fallback...');
            
            // jQuery fallback for older Bootstrap versions
            if (typeof $ !== 'undefined') {
                console.log('Using jQuery modal fallback');
                $('[data-bs-toggle="modal"]').on('click', function(e) {
                    e.preventDefault();
                    const target = $(this).attr('data-bs-target');
                    $(target).modal('show');
                });
                return;
            }
            
            console.error('No modal system available');
            return;
        }
        
        console.log('Bootstrap 5 detected, initializing...');
        
        // Find and handle modal triggers
        const triggers = document.querySelectorAll('[data-bs-toggle="modal"]');
        console.log(`Found ${triggers.length} modal triggers`);
        
        triggers.forEach(function(trigger, index) {
            console.log(`Setting up trigger ${index}: ${trigger.getAttribute('data-bs-target')}`);
            
            // Debounce function to prevent rapid clicks
            let isModalOpening = false;
            
            trigger.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                // Prevent multiple rapid clicks
                if (isModalOpening) {
                    console.log('Modal already opening, ignoring click');
                    return;
                }
                
                isModalOpening = true;
                
                const targetId = this.getAttribute('data-bs-target');
                const modalEl = document.querySelector(targetId);
                
                if (!modalEl) {
                    console.error('Modal element not found:', targetId);
                    isModalOpening = false;
                    return;
                }
                
                console.log('Showing modal:', targetId);
                
                try {
                    // Clear any existing instances
                    const existingModal = bootstrap.Modal.getInstance(modalEl);
                    if (existingModal) {
                        existingModal.dispose();
                    }
                    
                    // Disable body scrolling and transitions temporarily
                    document.body.style.overflow = 'hidden';
                    document.body.style.transition = 'none';
                    
                    // Create new modal instance
                    const modal = new bootstrap.Modal(modalEl, {
                        backdrop: true,
                        keyboard: true,
                        focus: true
                    });
                    
                    // Force show
                    modal.show();
                    
                    // Debug events
                    modalEl.addEventListener('shown.bs.modal', function() {
                        console.log('✓ Modal shown successfully:', targetId);
                        isModalOpening = false;
                        
                        // Re-enable body transitions after modal is shown
                        setTimeout(function() {
                            document.body.style.transition = '';
                        }, 300);
                    }, { once: true });
                    
                    modalEl.addEventListener('hidden.bs.modal', function() {
                        console.log('✓ Modal hidden:', targetId);
                        document.body.style.overflow = '';
                        document.body.style.transition = '';
                        isModalOpening = false;
                    }, { once: true });
                    
                } catch (error) {
                    console.error('Error showing modal:', error);
                    isModalOpening = false;
                    
                    // Manual fallback
                    modalEl.style.display = 'block';
                    modalEl.classList.add('show');
                    document.body.classList.add('modal-open');
                    
                    // Create backdrop manually
                    const backdrop = document.createElement('div');
                    backdrop.className = 'modal-backdrop fade show';
                    backdrop.onclick = function() {
                        modalEl.style.display = 'none';
                        modalEl.classList.remove('show');
                        document.body.classList.remove('modal-open');
                        backdrop.remove();
                        isModalOpening = false;
                    };
                    document.body.appendChild(backdrop);
                }
            });
        });
        
        console.log('✓ Modal initialization complete');
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeModals);
    } else {
        initializeModals();
    }
    
    // Additional load event as backup
    window.addEventListener('load', function() {
        setTimeout(initializeModals, 100);
    });
    
})();
</script>
@endsection