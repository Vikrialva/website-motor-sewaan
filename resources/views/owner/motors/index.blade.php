@extends('layouts.app')

@section('title', 'Daftar Motor Saya')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary me-3">
                        <i class="fas fa-arrow-left me-2"></i>Dashboard
                    </a>
                </div>
                <a href="{{ route('owner.motors.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Tambah Motor
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        {{-- untuk menampilkan daftar motor --}}
        @forelse($motors ?? [] as $motor)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card modern-motor-card shadow-lg border-0 h-100">
                    <!-- Motor Image -->
                    <figure class="card-img-container">
                        @if($motor->photo)
                            <img src="{{ Storage::url($motor->photo) }}" 
                                 class="card-img-top motor-image" 
                                 alt="{{ $motor->brand }}@if($motor->model && $motor->model !== null) {{ $motor->model }}@endif" />
                        @else
                            <div class="card-img-top motor-image-placeholder d-flex align-items-center justify-content-center">
                                <div class="text-center">
                                    <i class="fas fa-motorcycle fa-4x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Foto tidak tersedia</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Status Badge -->
                        <div class="position-absolute top-0 end-0 m-3">
                            @switch($motor->status)
                                @case('pending')
                                    <span class="badge badge-warning">
                                        <i class="fas fa-clock me-1"></i>Pending
                                    </span>
                                    @break
                                @case('verified')
                                    <span class="badge badge-success">
                                        <i class="fas fa-check-circle me-1"></i>Verified
                                    </span>
                                    @break
                                @case('available')
                                    <span class="badge badge-info">
                                        <i class="fas fa-check me-1"></i>Available
                                    </span>
                                    @break
                                @case('rented')
                                    <span class="badge badge-primary">
                                        <i class="fas fa-key me-1"></i>Rented
                                    </span>
                                    @break
                                @case('maintenance')
                                    <span class="badge badge-secondary">
                                        <i class="fas fa-tools me-1"></i>Maintenance
                                    </span>
                                    @break
                                @default
                                    <span class="badge badge-light">
                                        <i class="fas fa-question me-1"></i>Unknown
                                    </span>
                            @endswitch
                        </div>
                    </figure>

                    <!-- Card Body -->
                    <div class="card-body d-flex flex-column">
                        <!-- Motor Title -->
                        <h5 class="card-title motor-title">
                            <i class="fas fa-motorcycle me-2 text-primary"></i>
                            {{ $motor->brand ?? 'Motor' }}@if($motor->model && $motor->model !== null) {{ $motor->model }}@endif
                        </h5>

                        <!-- Motor Details -->
                        <div class="motor-details mb-3">
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="detail-item">
                                        <i class="fas fa-tachometer-alt text-info me-1"></i>
                                        <small class="text-muted">CC:</small>
                                        <span class="fw-bold">{{ $motor->cc ?? ($motor->type_cc ?? 'N/A') }}cc</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="detail-item">
                                        <i class="fas fa-id-card text-warning me-1"></i>
                                        <small class="text-muted">Plat:</small>
                                        <span class="fw-bold">{{ $motor->license_plate ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="detail-item">
                                        <i class="fas fa-calendar text-success me-1"></i>
                                        <small class="text-muted">Tahun:</small>
                                        <span class="fw-bold">{{ $motor->year ?? 'N/A' }}</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="detail-item">
                                        <i class="fas fa-palette text-danger me-1"></i>
                                        <small class="text-muted">Warna:</small>
                                        <span class="fw-bold">{{ $motor->color ?? 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Rental Rates -->
                        @if($motor->rentalRate)
                            <div class="rental-rates mb-3">
                                <h6 class="mb-2">
                                    <i class="fas fa-money-bill-wave text-success me-1"></i>
                                    Harga Sewa
                                </h6>
                                <div class="row g-1">
                                    <div class="col-4 text-center">
                                        <div class="rate-card daily">
                                            <small class="text-muted d-block">Harian</small>
                                            <strong class="text-primary">Rp {{ number_format($motor->rentalRate->daily_rate, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-4 text-center">
                                        <div class="rate-card weekly">
                                            <small class="text-muted d-block">Mingguan</small>
                                            <strong class="text-success">Rp {{ number_format($motor->rentalRate->weekly_rate, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                    <div class="col-4 text-center">
                                        <div class="rate-card monthly">
                                            <small class="text-muted d-block">Bulanan</small>
                                            <strong class="text-info">Rp {{ number_format($motor->rentalRate->monthly_rate, 0, ',', '.') }}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning alert-sm mb-3">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                <small>Harga sewa belum ditetapkan admin</small>
                            </div>
                        @endif

                        <!-- Card Actions -->
                        <div class="card-actions mt-auto">
                            <div class="d-flex gap-2 w-100">
                                <button class="btn btn-outline-primary btn-sm flex-fill">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </button>
                                <button class="btn btn-outline-info btn-sm flex-fill">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </button>
                                @if($motor->status === 'verified' || $motor->status === 'available')
                                    <button class="btn btn-outline-success btn-sm flex-fill">
                                        <i class="fas fa-chart-line me-1"></i>Stats
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                {{-- Enhanced Empty State --}}
                <div class="empty-state-container">
                    <div class="empty-state-card">
                        <div class="empty-state-icon">
                            <i class="fas fa-motorcycle"></i>
                        </div>
                        <h3 class="empty-state-title">Belum Ada Motor Terdaftar</h3>
                        <p class="empty-state-description">
                            Mulai perjalanan bisnis rental Anda dengan mendaftarkan motor pertama. 
                            Dapatkan penghasilan pasif dari motor yang Anda miliki!
                        </p>
                        <div class="empty-state-actions">
                            <a href="{{ route('owner.motors.create') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-plus me-2"></i>Daftarkan Motor Pertama
                            </a>
                            <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-secondary btn-lg ms-2">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                            </a>
                        </div>
                        <div class="empty-state-features mt-4">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="feature-item">
                                        <i class="fas fa-money-bill-wave text-success"></i>
                                        <h6>Penghasilan Pasif</h6>
                                        <small>Dapatkan 70% dari setiap transaksi</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="feature-item">
                                        <i class="fas fa-shield-alt text-primary"></i>
                                        <h6>Aman & Terpercaya</h6>
                                        <small>Sistem verifikasi ketat</small>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="feature-item">
                                        <i class="fas fa-chart-line text-info"></i>
                                        <h6>Kelola Mudah</h6>
                                        <small>Dashboard lengkap & real-time</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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
@endsection

<style>
/* Modern Motor Card Styling - DaisyUI Inspired */
.modern-motor-card {
    background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
    border-radius: 1rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
    position: relative;
}

.modern-motor-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
}

.card-img-container {
    position: relative;
    overflow: hidden;
    margin: 0;
}

.motor-image {
    height: 220px;
    object-fit: cover;
    transition: transform 0.3s ease;
    width: 100%;
}

.motor-image-placeholder {
    height: 220px;
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    border-radius: 0;
}

.modern-motor-card:hover .motor-image {
    transform: scale(1.05);
}

.motor-title {
    color: #1f2937;
    font-weight: 700;
    font-size: 1.25rem;
    margin-bottom: 1rem;
    line-height: 1.2;
}

.motor-details {
    background: #f8fafc;
    border-radius: 0.75rem;
    padding: 1rem;
    border: 1px solid #e2e8f0;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.25rem;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
}

.detail-item:last-child {
    margin-bottom: 0;
}

.rental-rates {
    background: linear-gradient(135deg, #ecfdf5 0%, #f0fdf4 100%);
    border-radius: 0.75rem;
    padding: 1rem;
    border: 1px solid #d1fae5;
}

.rate-card {
    background: white;
    border-radius: 0.5rem;
    padding: 0.5rem;
    border: 1px solid #e5e7eb;
    transition: all 0.2s ease;
}

.rate-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.rate-card.daily:hover {
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
}

.rate-card.weekly:hover {
    border-color: #10b981;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
}

.rate-card.monthly:hover {
    border-color: #06b6d4;
    box-shadow: 0 4px 12px rgba(6, 182, 212, 0.2);
}

.card-actions {
    padding-top: 1rem;
    border-top: 1px solid #f1f5f9;
}

.card-actions .btn {
    border-radius: 0.5rem;
    font-weight: 500;
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
    transition: all 0.2s ease;
}

.card-actions .btn:hover {
    transform: translateY(-1px);
}

/* Status Badges */
.badge {
    font-weight: 600;
    padding: 0.5rem 0.75rem;
    border-radius: 0.5rem;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.025em;
}

.badge-warning {
    background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
    color: white;
    border: none;
}

.badge-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
    border: none;
}

.badge-info {
    background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    color: white;
    border: none;
}

.badge-primary {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    border: none;
}

.badge-secondary {
    background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
    color: white;
    border: none;
}

.badge-light {
    background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
    color: #374151;
    border: 1px solid #d1d5db;
}

/* Alert Styling */
.alert-sm {
    padding: 0.5rem 0.75rem;
    font-size: 0.875rem;
    border-radius: 0.5rem;
    border: none;
}

.alert-warning {
    background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
    color: #92400e;
    border: 1px solid #f59e0b;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .modern-motor-card {
        margin-bottom: 1.5rem;
    }
    
    .motor-details .col-6 {
        flex: 0 0 100%;
        max-width: 100%;
    }
    
    .card-actions .btn {
        font-size: 0.8rem;
        padding: 0.4rem 0.8rem;
    }
}

/* Back Button Styling */
.btn-outline-secondary {
    border: 2px solid #e2e8f0;
    color: #64748b;
    font-weight: 600;
    border-radius: 0.75rem;
    padding: 0.75rem 1.5rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
}

.btn-outline-secondary:hover {
    border-color: #3b82f6;
    color: #3b82f6;
    background: linear-gradient(145deg, #f8fafc 0%, #e2e8f0 100%);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.btn-outline-secondary:active {
    transform: translateY(0);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Enhanced Empty State */
.empty-state-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
    padding: 2rem;
}

.empty-state-card {
    background: linear-gradient(145deg, #ffffff 0%, #f8f9ff 100%);
    border-radius: 1.5rem;
    padding: 3rem;
    text-align: center;
    max-width: 600px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    border: 1px solid #e2e8f0;
}

.empty-state-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 2rem;
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}

.empty-state-icon::before {
    content: '';
    position: absolute;
    width: 140px;
    height: 140px;
    border: 3px solid #3b82f6;
    border-radius: 50%;
    opacity: 0.3;
    animation: pulse 2s infinite;
}

.empty-state-icon i {
    font-size: 3rem;
    color: white;
}

.empty-state-title {
    color: #1f2937;
    font-weight: 700;
    font-size: 1.875rem;
    margin-bottom: 1rem;
}

.empty-state-description {
    color: #6b7280;
    font-size: 1.125rem;
    line-height: 1.6;
    margin-bottom: 2rem;
}

.empty-state-actions .btn {
    border-radius: 0.75rem;
    font-weight: 600;
    padding: 0.75rem 2rem;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.empty-state-actions .btn:hover {
    transform: translateY(-2px);
}

.empty-state-features {
    border-top: 1px solid #e5e7eb;
    padding-top: 2rem;
}

.feature-item {
    padding: 1rem;
    text-align: center;
}

.feature-item i {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.feature-item h6 {
    color: #1f2937;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.feature-item small {
    color: #6b7280;
}

/* Animation for cards */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes pulse {
    0%, 100% {
        transform: scale(1);
        opacity: 0.3;
    }
    50% {
        transform: scale(1.05);
        opacity: 0.1;
    }
}

.modern-motor-card {
    animation: fadeInUp 0.6s ease-out;
}

.empty-state-card {
    animation: fadeInUp 0.8s ease-out;
}

.modern-motor-card:nth-child(1) { animation-delay: 0.1s; }
.modern-motor-card:nth-child(2) { animation-delay: 0.2s; }
.modern-motor-card:nth-child(3) { animation-delay: 0.3s; }
.modern-motor-card:nth-child(4) { animation-delay: 0.4s; }
.modern-motor-card:nth-child(5) { animation-delay: 0.5s; }
.modern-motor-card:nth-child(6) { animation-delay: 0.6s; }
</style>