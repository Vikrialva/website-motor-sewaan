@extends('layouts.adminbar')

@section('title', 'Detail Pengembalian - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-dark fw-bold">
            <i class="fas fa-undo me-2 text-primary"></i>Detail Pengembalian
        </h1>
        <a href="{{ route('admin.returns.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- Motor Information -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-motorcycle me-2"></i>Informasi Motor</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            @if($return->motor->photo)
                                <img src="{{ Storage::url($return->motor->photo) }}" alt="{{ $return->motor->brand }}" 
                                     class="img-fluid rounded">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 120px;">
                                    <i class="fas fa-motorcycle fa-3x text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h6 class="fw-bold">{{ $return->motor->brand }} {{ $return->motor->model ?? '' }}</h6>
                            <table class="table table-sm table-borderless">
                                <tr>
                                    <td class="text-muted">Plat Nomor:</td>
                                    <td class="fw-bold">{{ $return->motor->license_plate ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Tahun:</td>
                                    <td>{{ $return->motor->year ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">CC:</td>
                                    <td>{{ $return->motor->type_cc ?? 'N/A' }}cc</td>
                                </tr>
                                <tr>
                                    <td class="text-muted">Status Saat Ini:</td>
                                    <td>
                                        @if($return->motor->status == 'rented')
                                            <span class="badge bg-info">Sedang Disewa</span>
                                        @elseif($return->motor->status == 'return_requested')
                                            <span class="badge bg-warning text-dark">Permintaan Kembali</span>
                                        @elseif($return->motor->status == 'available')
                                            <span class="badge bg-success">Tersedia</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($return->motor->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Renter Information -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-user me-2"></i>Informasi Penyewa</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Nama:</td>
                            <td class="fw-bold">{{ $return->renter->name }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Email:</td>
                            <td>{{ $return->renter->email }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Telepon:</td>
                            <td>{{ $return->renter->phone ?? 'N/A' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Booking Information -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-calendar-check me-2"></i>Informasi Booking</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">ID Booking:</td>
                            <td class="fw-bold">#{{ $return->booking->id }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Mulai:</td>
                            <td>{{ $return->booking->start_date->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal Selesai:</td>
                            <td>{{ $return->booking->end_date->format('d M Y') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Durasi:</td>
                            <td>{{ $return->booking->start_date->diffInDays($return->booking->end_date) + 1 }} hari</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Total Harga:</td>
                            <td class="fw-bold text-success">Rp {{ number_format($return->booking->price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted">Status Booking:</td>
                            <td>
                                @if($return->booking->status == 'confirmed')
                                    <span class="badge bg-primary">Aktif</span>
                                @elseif($return->booking->status == 'completed')
                                    <span class="badge bg-success">Selesai</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($return->booking->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Return Information -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="fas fa-undo me-2"></i>Informasi Pengembalian</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-borderless">
                        <tr>
                            <td class="text-muted">Tanggal Permintaan:</td>
                            <td class="fw-bold">{{ $return->requested_at->format('d M Y H:i') }}</td>
                        </tr>
                        @if($return->returned_at)
                        <tr>
                            <td class="text-muted">Tanggal Dikonfirmasi:</td>
                            <td class="fw-bold">{{ $return->returned_at->format('d M Y H:i') }}</td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted">Status:</td>
                            <td>
                                @if($return->status == 'pending')
                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                @elseif($return->status == 'confirmed')
                                    <span class="badge bg-success">Dikonfirmasi</span>
                                @elseif($return->status == 'rejected')
                                    <span class="badge bg-danger">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                        @if($return->confirmedBy)
                        <tr>
                            <td class="text-muted">Dikonfirmasi oleh:</td>
                            <td>{{ $return->confirmedBy->name }}</td>
                        </tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Notes Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Catatan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-muted">Catatan Penyewa:</h6>
                            <div class="p-3 bg-light rounded">
                                @if($return->return_notes)
                                    {{ $return->return_notes }}
                                @else
                                    <em class="text-muted">Tidak ada catatan dari penyewa</em>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">Catatan Admin:</h6>
                            <div class="p-3 bg-light rounded">
                                @if($return->admin_notes)
                                    {{ $return->admin_notes }}
                                @else
                                    <em class="text-muted">Belum ada catatan admin</em>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    @if($return->status == 'pending')
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h6 class="mb-3">Tindakan yang Diperlukan</h6>
                    <button class="btn btn-success me-3" onclick="approveReturn({{ $return->id }})">
                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Pengembalian
                    </button>
                    <button class="btn btn-danger" onclick="rejectReturn({{ $return->id }})">
                        <i class="fas fa-times-circle me-2"></i>Tolak Pengembalian
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
// Approve Return Function
function approveReturn(returnId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Konfirmasi Pengembalian',
            html: `
                <p>Apakah Anda yakin ingin mengkonfirmasi pengembalian ini?</p>
                <div class="mt-3">
                    <label for="admin_notes" class="form-label">Catatan Admin (Opsional):</label>
                    <textarea id="admin_notes" class="form-control" rows="3" placeholder="Masukkan catatan mengenai kondisi motor atau informasi lainnya..."></textarea>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Konfirmasi!',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                return document.getElementById('admin_notes').value;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                executeReturnAction(returnId, 'approve', result.value);
            }
        });
    } else {
        const notes = prompt('Masukkan catatan admin (opsional):');
        if (notes !== null) {
            executeReturnAction(returnId, 'approve', notes);
        }
    }
}

// Reject Return Function
function rejectReturn(returnId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Tolak Pengembalian',
            html: `
                <p>Apakah Anda yakin ingin menolak pengembalian ini?</p>
                <div class="mt-3">
                    <label for="reject_notes" class="form-label">Alasan Penolakan:</label>
                    <textarea id="reject_notes" class="form-control" rows="3" placeholder="Masukkan alasan penolakan..." required></textarea>
                </div>
            `,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Tolak',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const notes = document.getElementById('reject_notes').value;
                if (!notes.trim()) {
                    Swal.showValidationMessage('Alasan penolakan harus diisi');
                    return false;
                }
                return notes;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                executeReturnAction(returnId, 'reject', result.value);
            }
        });
    } else {
        const notes = prompt('Masukkan alasan penolakan:');
        if (notes && notes.trim()) {
            executeReturnAction(returnId, 'reject', notes);
        }
    }
}

// Execute Return Action Function
async function executeReturnAction(returnId, action, notes) {
    try {
        const response = await fetch(`/admin/returns/${returnId}/confirm`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                action: action,
                admin_notes: notes
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Berhasil!',
                    text: result.message,
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    window.location.reload();
                });
            } else {
                alert(result.message);
                window.location.reload();
            }
        } else {
            throw new Error(result.message || 'Terjadi kesalahan');
        }
        
    } catch (error) {
        console.error('Error:', error);
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Error!',
                text: error.message || 'Terjadi kesalahan saat memproses pengembalian',
                icon: 'error'
            });
        } else {
            alert(error.message || 'Terjadi kesalahan saat memproses pengembalian');
        }
    }
}
</script>
@endsection