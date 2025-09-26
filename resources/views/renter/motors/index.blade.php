@extends('layouts.app')

@section('title', 'Daftar Motor - Penyewa')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-search me-2"></i>Cari Motor</h2>
                <a href="{{ route('renter.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="brand" class="form-label">Merk</label>
                    <input type="text" class="form-control" id="brand" name="brand" 
                           value="{{ request('brand') }}" placeholder="Cari merk...">
                </div>
                <div class="col-md-3">
                    <label for="type_cc" class="form-label">Kapasitas</label>
                    <select class="form-select" id="type_cc" name="type_cc">
                        <option value="">Semua CC</option>
                        <option value="100" {{ request('type_cc') == '100' ? 'selected' : '' }}>100cc</option>
                        <option value="125" {{ request('type_cc') == '125' ? 'selected' : '' }}>125cc</option>
                        <option value="150" {{ request('type_cc') == '150' ? 'selected' : '' }}>150cc</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="max_price" class="form-label">Harga Maksimal</label>
                    <input type="number" class="form-control" id="max_price" name="max_price" 
                           value="{{ request('max_price') }}" placeholder="50000">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-search me-1"></i>Cari
                    </button>
                    <a href="{{ route('renter.motors') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Motors Grid -->
    <div class="row">
        @forelse($motors ?? [] as $motor)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($motor->photo)
                        <img src="{{ Storage::url($motor->photo) }}" class="card-img-top" 
                             alt="{{ ($motor->brand ?? 'Motor') }}@if($motor->model && $motor->model !== null) {{ $motor->model }}@endif" 
                             style="height: 200px; object-fit: cover;">
                    @else
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" 
                             style="height: 200px;">
                            <i class="fas fa-motorcycle fa-3x text-muted"></i>
                        </div>
                    @endif
                    
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            {{ $motor->brand ?? 'Motor' }}@if($motor->model && $motor->model !== null) {{ $motor->model }}@endif
                        </h5>
                        <p class="card-text">
                            <small class="text-muted">
                                {{ $motor->year ?? 'Tahun tidak diketahui' }} • 
                                @if($motor->cc && $motor->cc !== null){{ $motor->cc }}cc@elseif($motor->type_cc && $motor->type_cc !== null){{ $motor->type_cc }}cc@else CC tidak diketahui @endif • 
                                {{ $motor->plate_number ?? ($motor->license_plate ?? 'Plat tidak tersedia') }}
                            </small><br>
                            <strong>Pemilik:</strong> {{ $motor->owner->name ?? 'Tidak diketahui' }}<br>
                            <span class="badge bg-success">Tersedia</span>
                        </p>
                        
                        @if($motor->rentalRate)
                            <div class="mt-auto">
                                <div class="row text-center mb-3">
                                    <div class="col">
                                        <strong>Harian</strong><br>
                                        <span class="text-primary">Rp {{ number_format($motor->rentalRate->daily_rate ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="col">
                                        <strong>Mingguan</strong><br>
                                        <span class="text-success">Rp {{ number_format($motor->rentalRate->weekly_rate ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="col">
                                        <strong>Bulanan</strong><br>
                                        <span class="text-info">Rp {{ number_format($motor->rentalRate->monthly_rate ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                                
                                <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" 
                                        data-bs-target="#bookingModal{{ $motor->id }}">
                                    <i class="fas fa-calendar-plus me-2"></i>Sewa Sekarang
                                </button>
                            </div>
                        @else
                            <div class="mt-auto">
                                <div class="alert alert-warning">Harga belum ditetapkan</div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>


        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-motorcycle fa-3x text-muted mb-3"></i>
                    <h4>Tidak ada motor tersedia</h4>
                    <p class="text-muted">Coba ubah filter pencarian atau cek lagi nanti.</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if(isset($motors) && $motors->hasPages())
        <div class="d-flex justify-content-center">
            {{ $motors->links() }}
        </div>
    @endif
</div>

<!-- All Modals Outside Main Container -->
@if(isset($motors) && $motors->count() > 0)
    @foreach($motors as $motor)
        @if($motor->rentalRate)
            <div class="modal fade" id="bookingModal{{ $motor->id }}" tabindex="-1" 
                 aria-labelledby="bookingModalLabel{{ $motor->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="bookingModalLabel{{ $motor->id }}">Sewa {{ $motor->brand ?? 'Motor' }}@if($motor->model && $motor->model !== null) {{ $motor->model }}@endif</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('renter.bookings.store') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <input type="hidden" name="motor_id" value="{{ $motor->id }}">
                                
                                <div class="mb-3">
                                    <label for="start_date{{ $motor->id }}" class="form-label">Tanggal Mulai</label>
                                    <input type="date" class="form-control date-picker" id="start_date{{ $motor->id }}" 
                                           name="start_date" required min="{{ date('Y-m-d') }}" 
                                           data-modal-id="bookingModal{{ $motor->id }}">
                                </div>
                                
                                <div class="mb-3">
                                    <label for="duration_type{{ $motor->id }}" class="form-label">Tipe Sewa</label>
                                    <select class="form-select" id="duration_type{{ $motor->id }}" name="duration_type" required>
                                        <option value="">Pilih tipe sewa</option>
                                        <option value="daily">Harian</option>
                                        <option value="weekly">Mingguan</option>
                                        <option value="monthly">Bulanan</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="duration{{ $motor->id }}" class="form-label">Durasi</label>
                                    <input type="number" class="form-control" id="duration{{ $motor->id }}" 
                                           name="duration" required min="1" placeholder="Contoh: 3">
                                    <div class="form-text">Masukkan jumlah hari/minggu/bulan sesuai tipe sewa</div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Sewa Motor</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endif

<style>
/* Enhanced modal fixes for date picker compatibility */
.modal {
    z-index: 1055 !important;
}

.modal-backdrop {
    z-index: 1050 !important;
}

.modal-dialog {
    z-index: 1060 !important;
}

.modal.show {
    display: block !important;
}

/* Fix date picker z-index issues */
.modal .form-control[type="date"]::-webkit-calendar-picker-indicator {
    z-index: 1070 !important;
    position: relative;
}

/* Ensure modal stays visible during date picker interactions */
.modal.show .modal-dialog {
    pointer-events: auto !important;
}

/* Fix date input in modal */
.modal input[type="date"] {
    z-index: 1065 !important;
    position: relative;
}

.modal-content {
    background: white !important;
    border-radius: 0.375rem !important;
}

/* Force modal to be visible */
.modal.show .modal-dialog {
    transform: none !important;
    opacity: 1 !important;
    visibility: visible !important;
}

.modal.show .modal-content {
    opacity: 1 !important;
    visibility: visible !important;
    display: flex !important;
    flex-direction: column !important;
}
</style>

<script>
// Enhanced Modal System with Date Picker Fix
document.addEventListener('DOMContentLoaded', function() {
    console.log('� Initializing enhanced modal system...');
    
    // Check Bootstrap availability
    if (typeof bootstrap === 'undefined') {
        console.error('❌ Bootstrap tidak ditemukan!');
        return;
    }
    
    // Initialize all modals with proper settings
    const modals = document.querySelectorAll('.modal');
    modals.forEach(function(modalEl) {
        const modal = new bootstrap.Modal(modalEl, {
            backdrop: 'static', // Prevent closing on backdrop click
            keyboard: false,    // Prevent closing on escape key
            focus: true
        });
        
        // Store modal instance
        modalEl._modalInstance = modal;
        
        console.log(`✅ Modal initialized: ${modalEl.id}`);
    });
    
    // Handle modal triggers
    const triggers = document.querySelectorAll('[data-bs-toggle="modal"]');
    triggers.forEach(function(trigger) {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetSelector = this.getAttribute('data-bs-target');
            const modalEl = document.querySelector(targetSelector);
            
            if (modalEl && modalEl._modalInstance) {
                console.log(`🖱️ Membuka modal: ${targetSelector}`);
                modalEl._modalInstance.show();
            } else {
                console.error(`❌ Modal tidak ditemukan: ${targetSelector}`);
            }
        });
    });
    
    // Fix date picker issues in modals
    const datePickers = document.querySelectorAll('.modal input[type="date"]');
    datePickers.forEach(function(datePicker) {
        const modalId = datePicker.getAttribute('data-modal-id');
        const modalEl = document.getElementById(modalId);
        
        // Prevent modal from closing when date picker is opened
        datePicker.addEventListener('focus', function() {
            console.log('📅 Date picker focused - preserving modal');
            if (modalEl) {
                modalEl.style.pointerEvents = 'auto';
                modalEl.style.zIndex = '1055';
            }
        });
        
        // Ensure modal stays visible during date selection
        datePicker.addEventListener('click', function(e) {
            e.stopPropagation();
            console.log('📅 Date picker clicked');
        });
        
        // Handle date change
        datePicker.addEventListener('change', function() {
            console.log('📅 Date selected:', this.value);
            if (modalEl) {
                modalEl.style.pointerEvents = 'auto';
            }
        });
    });
    
    // Handle close buttons
    document.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function(closeBtn) {
        closeBtn.addEventListener('click', function() {
            const modalEl = this.closest('.modal');
            if (modalEl && modalEl._modalInstance) {
                console.log('❌ Menutup modal');
                modalEl._modalInstance.hide();
            }
        });
    });
    
    // Handle form submissions in modals
    document.querySelectorAll('.modal form').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
            }
        });
    });
    
    console.log('✅ Enhanced modal system initialized');
});

// Additional fix for date picker z-index issues
document.addEventListener('click', function(e) {
    // If clicking on date picker or its calendar
    if (e.target.type === 'date' || e.target.matches('.date-picker')) {
        const modal = e.target.closest('.modal');
        if (modal) {
            modal.style.zIndex = '1055';
            modal.style.pointerEvents = 'auto';
        }
    }
});
</script>

@endsection