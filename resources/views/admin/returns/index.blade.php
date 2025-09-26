@extends('layouts.adminbar')

@section('title', 'Kelola Pengembalian - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-dark fw-bold"><i class="fas fa-undo me-2 text-primary"></i>Kelola Pengembalian Motor</h1>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <h6 class="card-title fw-bold text-dark mb-3">Filter Berdasarkan Status</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.returns.index') }}" class="btn btn-sm rounded-pill px-3 {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                    Semua Pengembalian
                </a>
                <a href="{{ route('admin.returns.index', ['status' => 'pending']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'pending' ? 'btn-warning text-white' : 'btn-outline-warning' }}">
                    <i class="fas fa-hourglass-half me-1"></i> Menunggu Konfirmasi
                </a>
                <a href="{{ route('admin.returns.index', ['status' => 'confirmed']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'confirmed' ? 'btn-success' : 'btn-outline-success' }}">
                    <i class="fas fa-check-circle me-1"></i> Dikonfirmasi
                </a>
                <a href="{{ route('admin.returns.index', ['status' => 'rejected']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                    <i class="fas fa-times-circle me-1"></i> Ditolak
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            @if($returns->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col">Motor</th>
                                <th scope="col">Penyewa</th>
                                <th scope="col">Tanggal Permintaan</th>
                                <th scope="col">Status</th>
                                <th scope="col">Catatan Penyewa</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($returns as $return)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($return->motor->photo)
                                            <img src="{{ Storage::url($return->motor->photo) }}" alt="{{ $return->motor->brand }}" 
                                                 class="img-thumbnail rounded me-3" style="width: 60px; height: 45px; object-fit: cover;">
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center me-3" style="width: 60px; height: 45px;">
                                                <i class="fas fa-motorcycle text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark">{{ $return->motor->brand }} {{ $return->motor->model ?? '' }}</h6>
                                            <small class="text-muted">{{ $return->motor->license_plate ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ $return->renter->name }}</span><br>
                                    <small class="text-muted">{{ $return->renter->email }}</small>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $return->requested_at->format('d M Y') }}</span><br>
                                    <small class="text-muted">{{ $return->requested_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    @if($return->status == 'pending')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half me-1"></i> Menunggu</span>
                                    @elseif($return->status == 'confirmed')
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Dikonfirmasi</span>
                                        @if($return->returned_at)
                                            <br><small class="text-muted">{{ $return->returned_at->format('d M Y H:i') }}</small>
                                        @endif
                                    @elseif($return->status == 'rejected')
                                        <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    @if($return->return_notes)
                                        <small class="text-muted">{{ Str::limit($return->return_notes, 50) }}</small>
                                    @else
                                        <small class="text-muted fst-italic">Tidak ada catatan</small>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary rounded-circle" type="button" 
                                                id="dropdownMenuButton{{ $return->id }}" data-bs-toggle="dropdown" 
                                                aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" 
                                            aria-labelledby="dropdownMenuButton{{ $return->id }}">
                                            
                                            <!-- Detail Action -->
                                            <li>
                                                <a class="dropdown-item d-flex align-items-center" 
                                                   href="{{ route('admin.returns.show', $return->id) }}">
                                                    <i class="fas fa-eye text-info me-2"></i>
                                                    <span>Lihat Detail</span>
                                                </a>
                                            </li>
                                            
                                            @if($return->status == 'pending')
                                                <li><hr class="dropdown-divider"></li>
                                                
                                                <!-- Approve Action -->
                                                <li>
                                                    <button class="dropdown-item d-flex align-items-center text-success approve-btn" 
                                                            data-return-id="{{ $return->id }}">
                                                        <i class="fas fa-check-circle me-2"></i>
                                                        <span>Konfirmasi</span>
                                                    </button>
                                                </li>
                                                
                                                <!-- Reject Action -->
                                                <li>
                                                    <button class="dropdown-item d-flex align-items-center text-danger reject-btn" 
                                                            data-return-id="{{ $return->id }}">
                                                        <i class="fas fa-times-circle me-2"></i>
                                                        <span>Tolak</span>
                                                    </button>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $returns->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5 my-5">
                    <i class="fas fa-undo fa-5x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada pengembalian ditemukan</h5>
                    <p class="text-muted">
                        @if(request('status'))
                            Belum ada pengembalian dengan status "{{ ucfirst(request('status')) }}".
                        @else
                            Belum ada permintaan pengembalian motor.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Admin Returns JavaScript loaded');
    console.log('CSRF Token:', document.querySelector('meta[name="csrf-token"]')?.content);
    console.log('SweetAlert available:', typeof Swal !== 'undefined');
    
    // Event listeners for approve buttons
    document.querySelectorAll('.approve-btn').forEach(button => {
        button.addEventListener('click', function() {
            const returnId = this.getAttribute('data-return-id');
            console.log('Approve button clicked, return ID:', returnId);
            approveReturn(returnId);
        });
    });
    
    // Event listeners for reject buttons
    document.querySelectorAll('.reject-btn').forEach(button => {
        button.addEventListener('click', function() {
            const returnId = this.getAttribute('data-return-id');
            console.log('Reject button clicked, return ID:', returnId);
            rejectReturn(returnId);
        });
    });
});

// Approve Return Function
function approveReturn(returnId) {
    console.log('approveReturn called with ID:', returnId);
    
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
        } else {
            console.log('User cancelled approve action');
        }
    }
}

// Reject Return Function
function rejectReturn(returnId) {
    console.log('rejectReturn called with ID:', returnId);
    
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
        } else {
            console.log('User cancelled reject action or did not provide reason');
        }
    }
}

// Execute Return Action Function
async function executeReturnAction(returnId, action, notes) {
    console.log('executeReturnAction called:', { returnId, action, notes });
    
    try {
        // Check CSRF token
        const csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (!csrfToken) {
            throw new Error('CSRF token tidak ditemukan');
        }
        
        console.log('Sending request to:', `/admin/returns/${returnId}/confirm`);
        console.log('Request data:', { action, admin_notes: notes });
        
        const response = await fetch(`/admin/returns/${returnId}/confirm`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken.content,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                action: action,
                admin_notes: notes
            })
        });
        
        console.log('Response status:', response.status);
        console.log('Response ok:', response.ok);
        
        if (!response.ok) {
            const errorText = await response.text();
            console.error('Response not OK:', response.status, errorText);
            throw new Error(`HTTP ${response.status}: ${errorText}`);
        }
        
        const result = await response.json();
        console.log('Response data:', result);
        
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