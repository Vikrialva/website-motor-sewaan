@extends('layouts.adminbar')

@section('title', 'Kelola Motor - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-dark fw-bold"><i class="fas fa-motorcycle me-2 text-primary"></i>Kelola Motor</h1>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            <h6 class="card-title fw-bold text-dark mb-3">Filter Berdasarkan Status</h6>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.motors') }}" class="btn btn-sm rounded-pill px-3 {{ request('status') ? 'btn-outline-primary' : 'btn-primary' }}">
                    Semua Motor
                </a>
                <a href="{{ route('admin.motors', ['status' => 'pending']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'pending' ? 'btn-warning text-white' : 'btn-outline-warning' }}">
                    <i class="fas fa-hourglass-half me-1"></i> Menunggu Verifikasi
                </a>
                <a href="{{ route('admin.motors', ['status' => 'verified']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'verified' ? 'btn-success' : 'btn-outline-success' }}">
                    <i class="fas fa-check-circle me-1"></i> Terverifikasi
                </a>
                <a href="{{ route('admin.motors', ['status' => 'rejected']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">
                    <i class="fas fa-times-circle me-1"></i> Ditolak
                </a>
                <a href="{{ route('admin.motors', ['status' => 'rented']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'rented' ? 'btn-info' : 'btn-outline-info' }}">
                    <i class="fas fa-key me-1"></i> Disewa
                </a>
                <a href="{{ route('admin.motors', ['status' => 'return_requested']) }}" class="btn btn-sm rounded-pill px-3 {{ request('status') == 'return_requested' ? 'btn-warning text-white' : 'btn-outline-warning' }}">
                    <i class="fas fa-undo me-1"></i> Permintaan Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4 border-0">
        <div class="card-body">
            @if($motors->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col">Foto</th>
                                <th scope="col">Detail Motor</th>
                                <th scope="col">Pemilik</th>
                                <th scope="col">Status</th>
                                <th scope="col">Tarif Harian</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($motors as $motor)
                            <tr>
                                <td>
                                    @if($motor->photo)
                                        <img src="{{ Storage::url($motor->photo) }}" alt="{{ $motor->brand }} {{ $motor->model }}" 
                                             class="img-thumbnail rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 60px;">
                                            <i class="fas fa-motorcycle fa-2x text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <h6 class="mb-0 fw-bold text-dark">{{ $motor->brand }} {{ $motor->model ?? '' }}</h6>
                                    <small class="text-muted">{{ $motor->year ?? 'N/A' }} - {{ $motor->plate_number ?? 'N/A' }}</small>
                                    <div class="text-info">{{ $motor->type_cc ?? 'N/A' }}cc</div>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark">{{ $motor->owner->name }}</span><br>
                                    <small class="text-muted">{{ $motor->owner->email }}</small>
                                </td>
                                <td>
                                    @if($motor->status == 'pending')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half me-1"></i> Menunggu Verifikasi</span>
                                    @elseif($motor->status == 'verified')
                                        <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Terverifikasi</span>
                                    @elseif($motor->status == 'rejected')
                                        <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Ditolak</span>
                                    @elseif($motor->status == 'rented')
                                        <span class="badge bg-info"><i class="fas fa-key me-1"></i> Sedang Disewa</span>
                                    @elseif($motor->status == 'return_requested')
                                        <span class="badge bg-warning text-dark"><i class="fas fa-undo me-1"></i> Permintaan Kembali</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($motor->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if($motor->rentalRate)
                                        <span class="fw-bold text-primary">Rp {{ number_format($motor->rentalRate->daily_rate, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-muted">Belum diset</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary rounded-circle" type="button" 
                                                id="dropdownMenuButton{{ $motor->id }}" data-bs-toggle="dropdown" 
                                                aria-expanded="false" data-bs-auto-close="true">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" 
                                            aria-labelledby="dropdownMenuButton{{ $motor->id }}" 
                                            style="min-width: 180px;">
                                            
                                            <!-- Detail Action -->
                                            <li>
                                                <a class="dropdown-item d-flex align-items-center" 
                                                   href="{{ route('admin.motors.show', $motor->id) }}">
                                                    <i class="fas fa-eye text-info me-2"></i>
                                                    <span>Lihat Detail</span>
                                                </a>
                                            </li>
                                            
                                            <!-- Edit Action -->
                                            <li>
                                                <button class="dropdown-item d-flex align-items-center" 
                                                        onclick="editMotor({{ $motor->id }})">
                                                    <i class="fas fa-edit text-warning me-2"></i>
                                                    <span>Edit Motor</span>
                                                </button>
                                            </li>
                                            
                                            <li><hr class="dropdown-divider"></li>
                                            
                                            @if($motor->status == 'pending')
                                                <!-- Verify Action -->
                                                <li>
                                                    <button class="dropdown-item d-flex align-items-center text-success" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#verifyModal{{ $motor->id }}">
                                                        <i class="fas fa-check-circle me-2"></i>
                                                        <span>Verifikasi</span>
                                                    </button>
                                                </li>
                                                
                                                <!-- Reject Action -->
                                                <li>
                                                    <button class="dropdown-item d-flex align-items-center text-danger" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#rejectModal{{ $motor->id }}">
                                                        <i class="fas fa-times-circle me-2"></i>
                                                        <span>Tolak</span>
                                                    </button>
                                                </li>
                                            @elseif($motor->status == 'return_requested')
                                                <!-- Confirm Return Action -->
                                                <li>
                                                    <button class="dropdown-item d-flex align-items-center text-success" 
                                                            onclick="confirmReturn({{ $motor->id }})">
                                                        <i class="fas fa-check-circle me-2"></i>
                                                        <span>Konfirmasi Pengembalian</span>
                                                    </button>
                                                </li>
                                                
                                                <!-- Reject Return Action -->
                                                <li>
                                                    <button class="dropdown-item d-flex align-items-center text-danger" 
                                                            onclick="rejectReturn({{ $motor->id }})">
                                                        <i class="fas fa-times-circle me-2"></i>
                                                        <span>Tolak Pengembalian</span>
                                                    </button>
                                                </li>
                                            @else
                                                <!-- Change Status Action -->
                                                <li>
                                                    <button class="dropdown-item d-flex align-items-center text-primary" 
                                                            onclick="changeStatus({{ $motor->id }})">
                                                        <i class="fas fa-sync-alt me-2"></i>
                                                        <span>Ubah Status</span>
                                                    </button>
                                                </li>
                                            @endif
                                            
                                            <li><hr class="dropdown-divider"></li>
                                            
                                            <!-- Delete Action -->
                                            <li>
                                                <button class="dropdown-item d-flex align-items-center text-danger" 
                                                        onclick="deleteMotor({{ $motor->id }}, '{{ $motor->brand }} {{ $motor->model ?? '' }}')">
                                                    <i class="fas fa-trash me-2"></i>
                                                    <span>Hapus Motor</span>
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $motors->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5 my-5">
                    <i class="fas fa-motorcycle fa-5x text-muted mb-3"></i>
                    <h5 class="text-muted">Tidak ada motor ditemukan</h5>
                    <p class="text-muted">
                        @if(request('status'))
                            Belum ada motor dengan status "{{ ucfirst(request('status')) }}".
                        @else
                            Belum ada motor yang terdaftar di sistem.
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modals untuk setiap motor --}}
@if($motors->count() > 0)
    @foreach($motors as $motor)
        @if($motor->status == 'pending')
            {{-- Modal Verifikasi dengan styling modern --}}
            <div class="modal fade" id="verifyModal{{ $motor->id }}" tabindex="-1" aria-labelledby="verifyModalLabel{{ $motor->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="backdrop-filter: blur(10px);">
                        <div class="modal-header bg-success text-white">
                            <h5 class="modal-title" id="verifyModalLabel{{ $motor->id }}">
                                <i class="fas fa-check-circle me-2"></i>Verifikasi Motor
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.motors.verify', $motor) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="modal-body">
                                <div class="text-center mb-4">
                                    <h6 class="fw-bold text-lg">{{ $motor->brand }} {{ $motor->model ?? '' }}</h6>
                                    <p class="text-muted">Pemilik: {{ $motor->owner->name }}</p>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="daily_rate{{ $motor->id }}" class="form-label fw-bold">
                                        <i class="fas fa-calendar-day me-2 text-primary"></i>Tarif Harian (Rp)
                                    </label>
                                    <input type="number" 
                                           class="form-control form-control-lg" 
                                           id="daily_rate{{ $motor->id }}" 
                                           name="daily_rate" 
                                           min="1000" 
                                           placeholder="Masukkan tarif harian"
                                           required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="weekly_rate{{ $motor->id }}" class="form-label fw-bold">
                                        <i class="fas fa-calendar-week me-2 text-primary"></i>Tarif Mingguan (Rp)
                                    </label>
                                    <input type="number" 
                                           class="form-control form-control-lg" 
                                           id="weekly_rate{{ $motor->id }}" 
                                           name="weekly_rate" 
                                           min="1000" 
                                           placeholder="Masukkan tarif mingguan"
                                           required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="monthly_rate{{ $motor->id }}" class="form-label fw-bold">
                                        <i class="fas fa-calendar-alt me-2 text-primary"></i>Tarif Bulanan (Rp)
                                    </label>
                                    <input type="number" 
                                           class="form-control form-control-lg" 
                                           id="monthly_rate{{ $motor->id }}" 
                                           name="monthly_rate" 
                                           min="1000" 
                                           placeholder="Masukkan tarif bulanan"
                                           required>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light btn-lg" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Batal
                                </button>
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-check me-2"></i>Verifikasi Motor
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Modal Tolak dengan styling modern --}}
            <div class="modal fade" id="rejectModal{{ $motor->id }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $motor->id }}" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="backdrop-filter: blur(10px);">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title" id="rejectModalLabel{{ $motor->id }}">
                                <i class="fas fa-times-circle me-2"></i>Tolak Motor
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('admin.motors.reject', $motor) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="modal-body">
                                <div class="text-center mb-4">
                                    <h6 class="fw-bold text-lg">{{ $motor->brand }} {{ $motor->model ?? '' }}</h6>
                                    <p class="text-muted">Pemilik: {{ $motor->owner->name }}</p>
                                    <div class="alert alert-warning">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Apakah Anda yakin ingin menolak motor ini?
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="rejection_reason{{ $motor->id }}" class="form-label fw-bold">
                                        <i class="fas fa-comment me-2 text-danger"></i>Alasan Penolakan
                                    </label>
                                    <textarea class="form-control form-control-lg" 
                                              id="rejection_reason{{ $motor->id }}" 
                                              name="rejection_reason" 
                                              rows="4" 
                                              placeholder="Masukkan alasan penolakan motor ini dengan jelas..."
                                              required></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-light btn-lg" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-2"></i>Batal
                                </button>
                                <button type="submit" class="btn btn-danger btn-lg">
                                    <i class="fas fa-ban me-2"></i>Tolak Motor
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach
@endif

@endsection

<style>
/* Enhanced Dropdown Styling */
.dropdown-toggle::after {
    display: none;
}

.dropdown-menu {
    border-radius: 0.75rem;
    padding: 0.5rem 0;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.dropdown-item {
    padding: 0.75rem 1rem;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.2s ease;
    border-radius: 0;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
    transform: translateX(4px);
}

.dropdown-item i {
    width: 20px;
    text-align: center;
}

.dropdown-divider {
    margin: 0.5rem 0;
    opacity: 0.1;
}

/* Action Button Styling */
.btn-outline-secondary {
    width: 32px;
    height: 32px;
    border: 1px solid #dee2e6;
    color: #6c757d;
    transition: all 0.2s ease;
}

.btn-outline-secondary:hover {
    background-color: #e9ecef;
    border-color: #adb5bd;
    color: #495057;
    transform: scale(1.1);
}

.btn-outline-secondary:focus {
    box-shadow: 0 0 0 0.2rem rgba(108, 117, 125, 0.25);
}

/* Prevent dropdown from causing scroll */
.dropdown-menu {
    position: absolute;
    z-index: 1050;
    max-height: 300px;
    overflow-y: auto;
}

/* Auto-adjust dropdown position */
.dropdown-menu.show {
    display: block;
    animation: dropdownFadeIn 0.15s ease-out;
}

@keyframes dropdownFadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dropdown-menu {
        min-width: 160px !important;
        font-size: 0.8rem;
    }
    
    .dropdown-item {
        padding: 0.5rem 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.dropdown')) {
            const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
            openDropdowns.forEach(dropdown => {
                dropdown.classList.remove('show');
            });
        }
    });
    
    // Prevent dropdown scroll issues
    const dropdowns = document.querySelectorAll('.dropdown-menu');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('show.bs.dropdown', function(e) {
            const rect = e.target.getBoundingClientRect();
            const viewportHeight = window.innerHeight;
            
            // Check if dropdown would go below viewport
            if (rect.bottom + 200 > viewportHeight) {
                dropdown.classList.add('dropdown-menu-up');
            }
        });
    });
});

// Edit Motor Function
function editMotor(motorId) {
    try {
        // Create edit modal or redirect to edit page
        const editUrl = `/admin/motors/${motorId}/edit`;
        
        // Show loading state
        const button = event.target.closest('button');
        if (button) {
            const originalContent = button.innerHTML;
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Loading...';
            button.disabled = true;
            
            // Restore button state if redirect fails
            setTimeout(() => {
                if (button) {
                    button.innerHTML = originalContent;
                    button.disabled = false;
                }
            }, 3000);
        }
        
        // Redirect to edit page
        window.location.href = editUrl;
    } catch (error) {
        console.error('Error saat membuka halaman edit:', error);
        alert('Terjadi error saat membuka halaman edit.');
    }
}

// Change Status Function
function changeStatus(motorId) {
    // Create a simple status change modal
    const statuses = [
        { value: 'verified', label: 'Terverifikasi', class: 'success' },
        { value: 'pending', label: 'Menunggu Verifikasi', class: 'warning' },
        { value: 'rejected', label: 'Ditolak', class: 'danger' },
        { value: 'maintenance', label: 'Maintenance', class: 'secondary' }
    ];
    
    let options = statuses.map(status => 
        `<button class="btn btn-outline-${status.class} btn-sm m-1" onclick="updateStatus(${motorId}, '${status.value}')">${status.label}</button>`
    ).join('');
    
    // Show SweetAlert or custom modal
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Ubah Status Motor',
            html: `<div class="text-center">${options}</div>`,
            showConfirmButton: false,
            showCancelButton: true,
            cancelButtonText: 'Batal'
        });
    } else {
        // Fallback: simple confirm
        const newStatus = prompt('Masukkan status baru (verified/pending/rejected/maintenance):');
        if (newStatus) {
            updateStatus(motorId, newStatus);
        }
    }
}

// Update Status Function
function updateStatus(motorId, status) {
    try {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/motors/${motorId}/status`;
        
        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfTokenMeta) {
            alert('CSRF token tidak ditemukan. Halaman akan direload.');
            window.location.reload();
            return;
        }
        
        const csrfToken = csrfTokenMeta.getAttribute('content');
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'PATCH';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = csrfToken;
        
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        form.appendChild(statusInput);
        
        document.body.appendChild(form);
        form.submit();
        
        // Close any open SweetAlert
        if (typeof Swal !== 'undefined') {
            Swal.close();
        }
    } catch (error) {
        console.error('Error saat mengubah status:', error);
        alert('Terjadi error saat mengubah status motor.');
    }
}

// Delete Motor Function
function deleteMotor(motorId, motorName) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Hapus Motor?',
            text: `Apakah Anda yakin ingin menghapus motor "${motorName}"? Tindakan ini tidak dapat dibatalkan.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                executeDelete(motorId);
            }
        });
    } else {
        // Fallback: native confirm
        if (confirm(`Apakah Anda yakin ingin menghapus motor "${motorName}"?`)) {
            executeDelete(motorId);
        }
    }
}

// Execute Delete Function
function executeDelete(motorId) {
    try {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/admin/motors/${motorId}`;
        
        const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
        if (!csrfTokenMeta) {
            alert('CSRF token tidak ditemukan. Halaman akan direload.');
            window.location.reload();
            return;
        }
        
        const csrfToken = csrfTokenMeta.getAttribute('content');
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        
        const tokenInput = document.createElement('input');
        tokenInput.type = 'hidden';
        tokenInput.name = '_token';
        tokenInput.value = csrfToken;
        
        form.appendChild(methodInput);
        form.appendChild(tokenInput);
        
        document.body.appendChild(form);
        form.submit();
    } catch (error) {
        console.error('Error saat menghapus motor:', error);
        alert('Terjadi error saat menghapus motor. Silakan coba lagi.');
    }
}

// Confirm Return Function
function confirmReturn(motorId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Konfirmasi Pengembalian',
            html: `
                <p>Apakah Anda yakin ingin mengkonfirmasi pengembalian motor ini?</p>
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
                executeReturnAction(motorId, 'approve', result.value);
            }
        });
    } else {
        const notes = prompt('Masukkan catatan admin (opsional):');
        if (notes !== null) {
            executeReturnAction(motorId, 'approve', notes);
        }
    }
}

// Reject Return Function
function rejectReturn(motorId) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Tolak Pengembalian',
            html: `
                <p>Apakah Anda yakin ingin menolak pengembalian motor ini?</p>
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
                executeReturnAction(motorId, 'reject', result.value);
            }
        });
    } else {
        const notes = prompt('Masukkan alasan penolakan:');
        if (notes && notes.trim()) {
            executeReturnAction(motorId, 'reject', notes);
        }
    }
}

// Execute Return Action Function
async function executeReturnAction(motorId, action, notes) {
    try {
        // Find the return record for this motor
        const response = await fetch(`/admin/motors/${motorId}/returns`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) {
            throw new Error('Gagal mengambil data pengembalian');
        }
        
        const returnData = await response.json();
        
        if (!returnData.return_id) {
            throw new Error('Data pengembalian tidak ditemukan');
        }
        
        // Submit the return action
        const submitResponse = await fetch(`/admin/returns/${returnData.return_id}/confirm`, {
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
        
        const result = await submitResponse.json();
        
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

