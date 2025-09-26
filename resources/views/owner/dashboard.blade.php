@extends('layouts.app')

@section('title', 'Dashboard Pemilik')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Pemilik</h2>
                <a href="{{ route('owner.motors.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Daftarkan Motor Baru
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['total_motors'] }}</h4>
                            <p class="mb-0">Total Motor</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-motorcycle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['verified_motors'] }}</h4>
                            <p class="mb-0">Motor Terverifikasi</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['rented_motors'] }}</h4>
                            <p class="mb-0">Motor Disewa</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-key fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
                            <p class="mb-0">Pendapatan Bulan Ini</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-money-bill-wave fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Motor Terdaftar</h5>
                    <a href="{{ route('owner.motors') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if($motors->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Foto</th>
                                        <th>Merk</th>
                                        <th>CC</th>
                                        <th>Plat Nomor</th>
                                        <th>Status</th>
                                        <th>Harga Sewa/Hari</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($motors->take(5) as $motor)
                                        <tr>
                                            <td>
                                                @if($motor->photo)
                                                    <img src="{{ Storage::url($motor->photo) }}" alt="{{ $motor->brand }}" 
                                                         class="img-thumbnail" style="width: 60px; height: 60px; object-fit: cover;">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 60px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            <td>{{ $motor->brand }}</td>
                                            <td>{{ $motor->type_cc }}cc</td>
                                            <td>{{ $motor->plate_number }}</td>
                                            <td>
                                                @switch($motor->status)
                                                    @case('pending')
                                                        <span class="badge bg-warning">Menunggu Verifikasi</span>
                                                        @break
                                                    @case('verified')
                                                        <span class="badge bg-success">Terverifikasi</span>
                                                        @break
                                                    @case('available')
                                                        <span class="badge bg-info">Tersedia</span>
                                                        @break
                                                    @case('rented')
                                                        <span class="badge bg-primary">Disewa</span>
                                                        @break
                                                    @case('maintenance')
                                                        <span class="badge bg-secondary">Maintenance</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                @if($motor->rentalRate)
                                                    Rp {{ number_format($motor->rentalRate->daily_rate, 0, ',', '.') }}
                                                @else
                                                    <span class="text-muted">Belum diset</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-motorcycle fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada motor yang didaftarkan</p>
                            <a href="{{ route('owner.motors.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Daftarkan Motor Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Styling Umum */
    body {
        background-color: #f0f2f5;
        font-family: 'Poppins', sans-serif;
    }

    /* Card Styling */
    .card {
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: none;
        transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    }

    .card .card-body {
        padding: 1.5rem;
    }

    /* Header Dashboard */
    .d-flex.justify-content-between.align-items-center.mb-4 h2 {
        font-weight: 600;
        color: #333;
    }

    /* Tombol */
    .btn-primary {
        background-color: #4A90E2;
        border-color: #4A90E2;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-primary:hover {
        background-color: #357ABD;
        border-color: #357ABD;
    }

    .btn-outline-primary {
        border-color: #4A90E2;
        color: #4A90E2;
        border-radius: 8px;
        font-weight: 500;
    }

    .btn-outline-primary:hover {
        background-color: #4A90E2;
        color: #fff;
    }

    /* Statistik Card */
    .card.bg-primary {
        background-color: #4A90E2 !important;
    }

    .card.bg-success {
        background-color: #5CB85C !important;
    }

    .card.bg-warning {
        background-color: #F8B01C !important;
    }

    .card.bg-info {
        background-color: #5BC0DE !important;
    }

    .card .fa-2x {
        opacity: 0.8;
    }

    /* Tabel Styling */
    .table th {
        font-weight: 600;
        color: #555;
        border-top: none;
    }

    .table tr {
        transition: background-color 0.2s ease-in-out;
    }

    .table tbody tr:hover {
        background-color: #f5f5f5;
    }

    .img-thumbnail {
        border-radius: 8px;
        border: 1px solid #ddd;
    }

    /* Badge Styling */
    .badge {
        padding: 0.5em 0.8em;
        border-radius: 12px;
        font-weight: 500;
        text-transform: capitalize;
    }

    .badge.bg-warning {
        background-color: #ffe082 !important;
        color: #664f00 !important;
    }
    .badge.bg-success {
        background-color: #a5d6a7 !important;
        color: #1b5e20 !important;
    }
    .badge.bg-info {
        background-color: #81d4fa !important;
        color: #01579b !important;
    }
    .badge.bg-primary {
        background-color: #90caf9 !important;
        color: #0d47a1 !important;
    }
    .badge.bg-secondary {
        background-color: #e0e0e0 !important;
        color: #424242 !important;
    }
</style>
@endsection