@extends('layouts.adminbar')

@section('title', 'Detail Motor - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.motors') }}">Kelola Motor</a></li>
                    <li class="breadcrumb-item active">Detail Motor</li>
                </ol>
            </nav>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-motorcycle me-2 text-primary"></i>Detail Motor
            </h1>
        </div>
        <a href="{{ route('admin.motors') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Motor Information Card -->
        <div class="col-md-8">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($motor->photo)
                                <img src="{{ Storage::url($motor->photo) }}" 
                                     alt="{{ $motor->brand }} {{ $motor->model }}" 
                                     class="img-fluid rounded shadow-sm">
                            @else
                                <div class="bg-light rounded shadow-sm d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-motorcycle fa-4x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h2 class="fw-bold text-primary">{{ $motor->brand }} {{ $motor->model ?? '' }}</h2>
                            <div class="mb-3">
                                @if($motor->status == 'pending')
                                    <span class="badge bg-warning text-dark fs-6">
                                        <i class="fas fa-hourglass-half me-1"></i>Menunggu Verifikasi
                                    </span>
                                @elseif($motor->status == 'verified')
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check-circle me-1"></i>Terverifikasi
                                    </span>
                                @elseif($motor->status == 'rejected')
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-times-circle me-1"></i>Ditolak
                                    </span>
                                @endif
                            </div>
                            
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold text-muted" width="120">Tahun:</td>
                                    <td>{{ $motor->year ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Plat Nomor:</td>
                                    <td>{{ $motor->plate_number ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Kapasitas CC:</td>
                                    <td>{{ $motor->type_cc ?? 'N/A' }}cc</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Warna:</td>
                                    <td>{{ $motor->color ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold text-muted">Deskripsi:</td>
                                    <td>{{ $motor->description ?? 'Tidak ada deskripsi' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Owner & Pricing Information -->
        <div class="col-md-4">
            <!-- Owner Information -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user me-2"></i>Informasi Pemilik
                    </h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2" style="width: 60px; height: 60px;">
                            <i class="fas fa-user fa-2x"></i>
                        </div>
                        <h6 class="fw-bold">{{ $motor->owner->name }}</h6>
                        <p class="text-muted mb-0">{{ $motor->owner->email }}</p>
                    </div>
                    
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="border-end">
                                <div class="fw-bold text-primary">{{ $motor->owner->motors()->count() }}</div>
                                <small class="text-muted">Total Motor</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-success">{{ $motor->owner->motors()->where('status', 'verified')->count() }}</div>
                            <small class="text-muted">Terverifikasi</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pricing Information -->
            @if($motor->rentalRate)
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tags me-2"></i>Tarif Sewa
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="border-bottom pb-2">
                                <div class="fw-bold text-success fs-5">Rp {{ number_format($motor->rentalRate->daily_rate, 0, ',', '.') }}</div>
                                <small class="text-muted">Per Hari</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border-end">
                                <div class="fw-bold text-primary">Rp {{ number_format($motor->rentalRate->weekly_rate, 0, ',', '.') }}</div>
                                <small class="text-muted">Per Minggu</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-info">Rp {{ number_format($motor->rentalRate->monthly_rate, 0, ',', '.') }}</div>
                            <small class="text-muted">Per Bulan</small>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-tags me-2"></i>Tarif Sewa
                    </h5>
                </div>
                <div class="card-body text-center">
                    <i class="fas fa-exclamation-circle fa-3x text-muted mb-3"></i>
                    <p class="text-muted">Tarif belum ditetapkan</p>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Booking History -->
    @if($motor->bookings->count() > 0)
    <div class="card shadow-sm border-0">
        <div class="card-header bg-light">
            <h5 class="card-title mb-0">
                <i class="fas fa-history me-2"></i>Riwayat Booking ({{ $motor->bookings->count() }})
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>Penyewa</th>
                            <th>Tanggal Sewa</th>
                            <th>Durasi</th>
                            <th>Total Bayar</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($motor->bookings as $booking)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $booking->renter->name }}</div>
                                <small class="text-muted">{{ $booking->renter->email }}</small>
                            </td>
                            <td>
                                <div>{{ $booking->start_date->format('d/m/Y') }}</div>
                                <small class="text-muted">s/d {{ $booking->end_date->format('d/m/Y') }}</small>
                            </td>
                            <td>{{ $booking->start_date->diffInDays($booking->end_date) + 1 }} hari</td>
                            <td class="fw-bold text-success">Rp {{ number_format($booking->price, 0, ',', '.') }}</td>
                            <td>
                                @if($booking->status == 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu</span>
                                @elseif($booking->status == 'confirmed')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                @elseif($booking->status == 'active')
                                    <span class="badge bg-info">Aktif</span>
                                @elseif($booking->status == 'completed')
                                    <span class="badge bg-primary">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="card shadow-sm border-0">
        <div class="card-body text-center py-5">
            <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
            <h5 class="text-muted">Belum Ada Booking</h5>
            <p class="text-muted">Motor ini belum pernah dibooking oleh siapa pun.</p>
        </div>
    </div>
    @endif
</div>
@endsection