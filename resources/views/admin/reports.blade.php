@extends('layouts.adminbar')

@section('title', 'Laporan')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-5">
        <div class="col-12">
            <h1 class="fw-bolder text-dark"><i class="fas fa-chart-line me-3 text-primary"></i>Dashboard Analitik</h1>
            <p class="text-secondary fs-5">Ringkasan performa dan statistik utama platform rental motor.</p>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-8 col-xl-6">
            <div class="card border-0 shadow rounded-3">
                <div class="card-body">
                    <h6 class="card-title fw-bold text-secondary mb-3"><i class="fas fa-calendar-alt me-2"></i>Filter Periode</h6>
                    <form method="GET" action="{{ route('admin.reports') }}">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label text-muted">Dari Tanggal</label>
                                <input type="date" class="form-control" name="start_date" value="{{ request('start_date', now()->subMonth()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted">Sampai Tanggal</label>
                                <input type="date" class="form-control" name="end_date" value="{{ request('end_date', now()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100 fw-bold">
                                    <i class="fas fa-filter me-2"></i>Terapkan Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg bg-gradient-primary text-white h-100 rounded-3 custom-card-shadow">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-uppercase opacity-75 fw-semibold">Total Booking</p>
                            <h2 class="fw-bolder mb-0">{{ $stats['total_bookings'] }}</h2>
                        </div>
                        <div class="fs-2 opacity-50 p-2 rounded-circle bg-white bg-opacity-10">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg bg-gradient-success text-white h-100 rounded-3 custom-card-shadow">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-uppercase opacity-75 fw-semibold">Total Pendapatan</p>
                            <h3 class="fw-bolder mb-0">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                        </div>
                        <div class="fs-2 opacity-50 p-2 rounded-circle bg-white bg-opacity-10">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg bg-gradient-warning text-dark h-100 rounded-3 custom-card-shadow">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-uppercase opacity-75 fw-semibold">Motor Aktif</p>
                            <h2 class="fw-bolder mb-0">{{ $stats['active_motors'] }}</h2>
                        </div>
                        <div class="fs-2 opacity-50 p-2 rounded-circle bg-dark bg-opacity-10">
                            <i class="fas fa-motorcycle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3">
            <div class="card border-0 shadow-lg bg-gradient-info text-white h-100 rounded-3 custom-card-shadow">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="mb-1 text-uppercase opacity-75 fw-semibold">Total Pengguna</p>
                            <h2 class="fw-bolder mb-0">{{ $stats['total_users'] }}</h2>
                        </div>
                        <div class="fs-2 opacity-50 p-2 rounded-circle bg-white bg-opacity-10">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <div class="card border-0 shadow rounded-3">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-line me-2 text-primary"></i>Tren Booking Bulanan</h5>
                    <p class="text-muted small">Volume transaksi sewa dari waktu ke waktu</p>
                </div>
                <div class="card-body pt-0">
                    <div style="height: 300px;">
                        <canvas id="bookingChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-5">
            <div class="card border-0 shadow rounded-3 h-100">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-trophy me-2 text-warning"></i>Motor Terpopuler</h5>
                    <p class="text-muted small">Motor yang paling banyak diminati penyewa</p>
                </div>
                <div class="card-body pt-3">
                    @forelse($topMotors as $index => $motor)
                        <div class="d-flex align-items-center mb-3 p-2 rounded hover-bg-light">
                            <div class="badge bg-primary rounded-circle me-3" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                                {{ $index + 1 }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold text-dark">{{ $motor->brand }} {{ $motor->model }}</div>
                                <small class="text-secondary">{{ $motor->bookings_count }} booking</small>
                            </div>
                            <i class="fas fa-chevron-right text-muted opacity-50"></i>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-motorcycle fa-3x text-muted mb-3 opacity-25"></i>
                            <p class="text-muted mb-0">Belum ada data motor terpopuler saat ini.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="card border-0 shadow rounded-3">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-dollar-sign me-2 text-success"></i>Pendapatan Bulanan</h5>
                    <p class="text-muted small">Perbandingan total pendapatan bulanan</p>
                </div>
                <div class="card-body pt-0">
                    <div style="height: 250px;">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6">
            <div class="card border-0 shadow rounded-3">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-chart-pie me-2 text-info"></i>Distribusi Status Booking</h5>
                    <p class="text-muted small">Persentase status booking yang ada</p>
                </div>
                <div class="card-body pt-0">
                    <div style="height: 250px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow rounded-3">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-history me-2 text-secondary"></i>10 Booking Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Penyewa</th>
                                    <th>Motor</th>
                                    <th>Mulai Sewa</th>
                                    <th>Durasi</th>
                                    <th>Total Biaya</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBookings as $index => $booking)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar placeholder me-3">
                                                    <div class="bg-primary text-white rounded-circle fs-6" style="width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;">
                                                        <span class="fw-bold">{{ strtoupper(substr($booking->renter->name, 0, 1)) }}</span>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark">{{ $booking->renter->name }}</div>
                                                    <small class="text-muted">{{ $booking->renter->email }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="fw-semibold">{{ $booking->motor->brand }} {{ $booking->motor->model }}</div>
                                            <small class="text-secondary">{{ $booking->motor->license_plate }}</small>
                                        </td>
                                        <td class="text-nowrap">{{ $booking->start_date->format('d M Y, H:i') }}</td>
                                        <td>
                                            @if(isset($booking->duration))
                                                <span class="badge bg-light text-dark fw-semibold">{{ $booking->duration }} hari</span>
                                            @else
                                                <span class="badge bg-light text-dark fw-semibold">{{ $booking->start_date->diffInDays($booking->end_date) + 1 }} hari</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold text-success">
                                            @if(isset($booking->total_cost))
                                                Rp {{ number_format($booking->total_cost, 0, ',', '.') }}
                                            @else
                                                Rp {{ number_format($booking->price, 0, ',', '.') }}
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusClass = [
                                                    'pending' => 'warning',
                                                    'active' => 'success',
                                                    'ongoing' => 'success',
                                                    'completed' => 'primary',
                                                    'cancelled' => 'danger',
                                                    'return_requested' => 'info'
                                                ];
                                                $currentStatus = strtolower($booking->status);
                                                $badgeColor = $statusClass[$currentStatus] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $badgeColor }} text-capitalize">{{ str_replace('_', ' ', $currentStatus) }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                                                <p class="mb-0">Tidak ada data booking dalam periode ini.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom Gradients (Requires Bootstrap 5 with extended utilities if not using external CSS) */
/* Jika Anda menggunakan Bootstrap murni, Anda harus menambahkan CSS ini di file styles.css Anda */
.bg-gradient-primary {
    background-image: linear-gradient(135deg, #0d6efd 0%, #0c59cc 100%);
}
.bg-gradient-success {
    background-image: linear-gradient(135deg, #198754 0%, #157347 100%);
}
.bg-gradient-warning {
    background-image: linear-gradient(135deg, #ffc107 0%, #e0ac00 100%);
}
.bg-gradient-info {
    background-image: linear-gradient(135deg, #0dcaf0 0%, #0a99b8 100%);
}

.custom-card-shadow {
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.hover-bg-light:hover {
    background-color: #f8f9fa; /* Warna light Bootstrap */
}

/* Mengatur tinggi container canvas untuk responsivitas Chart.js */
#bookingChart, #revenueChart, #statusChart {
    max-height: 100%;
    width: 100%;
}
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Pastikan container chart memiliki tinggi yang ditentukan di CSS
    
    // --- Chart Logic START ---
    
    // Booking Chart
    const bookingCtx = document.getElementById('bookingChart').getContext('2d');
    const bookingLabels = @json($bookingChart['labels'] ?? []);
    const bookingData = @json($bookingChart['data'] ?? []);
    
    new Chart(bookingCtx, {
        type: 'line',
        data: {
            labels: bookingLabels,
            datasets: [{
                label: 'Jumlah Booking',
                data: bookingData,
                // Warna diubah agar sesuai dengan primary Bootstrap
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // Penting untuk container dengan tinggi tetap
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueLabels = @json($revenueChart['labels'] ?? []);
    const revenueData = @json($revenueChart['data'] ?? []);
    
    new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: revenueLabels,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: revenueData,
                backgroundColor: '#198754', // Warna hijau Bootstrap
                borderColor: '#157347',
                borderWidth: 1,
                borderRadius: 5 // Menambahkan border radius pada bar
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) {
                                label += ': ';
                            }
                            if (context.parsed.y !== null) {
                                label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            // Format mata uang yang lebih singkat untuk sumbu Y
                            if (value >= 1000000) return 'Rp ' + (value / 1000000).toFixed(1) + ' Jt';
                            if (value >= 1000) return 'Rp ' + (value / 1000) + ' Rb';
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    const statusLabels = @json($statusChart['labels'] ?? []);
    const statusData = @json($statusChart['data'] ?? []);
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusLabels,
            datasets: [{
                data: statusData,
                // Menggunakan warna Bootstrap standar untuk konsistensi
                backgroundColor: [
                    '#198754', // Success (Aktif/Ongoing)
                    '#ffc107', // Warning (Pending)
                    '#0dcaf0', // Info (Return Requested)
                    '#dc3545', // Danger (Cancelled)
                    '#0d6efd', // Primary (Completed)
                    '#6c757d'  // Secondary (Lainnya)
                ],
                hoverOffset: 10 // Efek hover lebih menonjol
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '75%', // Membuat Doughnut lebih ramping (donat)
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = ((value / total) * 100).toFixed(1) + '%';
                            return `${label}: ${value} (${percentage})`;
                        }
                    }
                }
            }
        }
    });
    // --- Chart Logic END ---
</script>
@endsection