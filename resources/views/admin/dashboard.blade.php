@extends('layouts.adminbar')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container py-4">
    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold text-dark"><i class="fas fa-cogs me-2 text-primary"></i>Dashboard Admin</h2>
            <p class="text-muted">Selamat datang di panel admin. Berikut adalah ringkasan platform Anda.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-2">
            <div class="card shadow-sm h-100 border-0 bg-primary text-white">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h3 class="card-title fw-bold">{{ $stats['total_motors'] }}</h3>
                    <p class="card-text text-center text-white-50">Total Motor</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2">
            <div class="card shadow-sm h-100 border-0 bg-warning text-dark">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h3 class="card-title fw-bold">{{ $stats['pending_motors'] }}</h3>
                    <p class="card-text text-center text-dark-50">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2">
            <div class="card shadow-sm h-100 border-0 bg-success text-white">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h3 class="card-title fw-bold">{{ $stats['verified_motors'] }}</h3>
                    <p class="card-text text-center text-white-50">Terverifikasi</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2">
            <div class="card shadow-sm h-100 border-0 bg-info text-white">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h3 class="card-title fw-bold">{{ $stats['active_bookings'] }}</h3>
                    <p class="card-text text-center text-white-50">Booking Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2">
            <div class="card shadow-sm h-100 border-0 bg-dark text-white">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h3 class="card-title fw-bold">{{ $stats['total_users'] }}</h3>
                    <p class="card-text text-center text-white-50">Total Pengguna</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-2">
            <div class="card shadow-sm h-100 border-0 bg-secondary text-white">
                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                    <h3 class="card-title fw-bold">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h3>
                    <p class="card-text text-center text-white-50">Pendapatan Admin</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Users Management -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4">
                    <h5 class="fw-bold mb-0"><i class="fas fa-users me-2 text-primary"></i>Manajemen Pengguna</h5>
                    <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addUserModal">
                        <i class="fas fa-plus me-2"></i>Tambah User
                    </button>
                </div>
                <div class="card-body">
                    <div class="overflow-x-auto">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Terdaftar</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($users->where('role', '!=', 'admin') as $index => $user)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar placeholder me-3">
                                                    <div class="bg-primary text-white rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                        <span class="text-sm fw-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                                    </div>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $user->name }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @if($user->role == 'pemilik')
                                                <span class="badge bg-success">Pemilik</span>
                                            @elseif($user->role == 'penyewa')
                                                <span class="badge bg-info">Penyewa</span>
                                            @else
                                                <span class="badge bg-secondary">{{ ucfirst($user->role) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $user->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    <li>
                                                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#editUserModal{{ $user->id }}">
                                                            <i class="fas fa-edit me-2"></i>Edit
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-danger" href="#" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}">
                                                            <i class="fas fa-trash me-2"></i>Hapus
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="fas fa-users fa-3x mb-3 opacity-25"></i>
                                                <p>Belum ada data pengguna</p>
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

    <!-- Modal Tambah User -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('admin.users.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="addUserModalLabel">Tambah Pengguna Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="role" class="form-label">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                <option value="">Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="pemilik">Pemilik</option>
                                <option value="penyewa">Penyewa</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit & Delete untuk setiap user akan di-generate di controller -->
    @foreach($users as $user)
        <!-- Modal Edit User -->
        <div class="modal fade" id="editUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="editUserModalLabel{{ $user->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title" id="editUserModalLabel{{ $user->id }}">Edit Pengguna</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="edit_name{{ $user->id }}" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="edit_name{{ $user->id }}" name="name" value="{{ $user->name }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_email{{ $user->id }}" class="form-label">Email</label>
                                <input type="email" class="form-control" id="edit_email{{ $user->id }}" name="email" value="{{ $user->email }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="edit_role{{ $user->id }}" class="form-label">Role</label>
                                <select class="form-select" id="edit_role{{ $user->id }}" name="role" required>
                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="pemilik" {{ $user->role == 'pemilik' ? 'selected' : '' }}>Pemilik</option>
                                    <option value="penyewa" {{ $user->role == 'penyewa' ? 'selected' : '' }}>Penyewa</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="edit_password{{ $user->id }}" class="form-label">Password Baru (Kosongkan jika tidak diubah)</label>
                                <input type="password" class="form-control" id="edit_password{{ $user->id }}" name="password">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Delete User -->
        @if($user->id !== auth()->guard('admin')->id())
            <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" aria-labelledby="deleteUserModalLabel{{ $user->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteUserModalLabel{{ $user->id }}">Hapus Pengguna</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    Apakah Anda yakin ingin menghapus pengguna <strong>{{ $user->name }}</strong>?
                                    <br><small>Tindakan ini tidak dapat dibatalkan.</small>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    @endforeach

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4">
                    <h5 class="fw-bold mb-0">Motor Menunggu Verifikasi</h5>
                    <a href="{{ route('admin.motors') }}?status=pending" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if($recentMotors->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($recentMotors as $motor)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <h6 class="mb-0">{{ $motor->brand }} - {{ $motor->type_cc }}cc</h6>
                                        <small class="text-muted">{{ $motor->plate_number }} | {{ $motor->owner->name }}</small>
                                    </div>
                                    <a href="{{ route('admin.motors') }}" class="btn btn-sm btn-warning rounded-pill">Verifikasi</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="d-flex justify-content-center align-items-center h-100">
                            <p class="text-muted text-center py-5">Tidak ada motor yang menunggu verifikasi.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center pt-4">
                    <h5 class="fw-bold mb-0">Booking Menunggu Konfirmasi</h5>
                    <a href="{{ route('admin.bookings') }}?status=pending" class="btn btn-sm btn-outline-primary rounded-pill">Lihat Semua</a>
                </div>
                <div class="card-body">
                    @if($recentBookings->count() > 0)
                        <ul class="list-group list-group-flush">
                            @foreach($recentBookings as $booking)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <div>
                                        <h6 class="mb-0">{{ $booking->motor->brand }}</h6>
                                        <small class="text-muted">{{ $booking->renter->name }} | Rp {{ number_format($booking->price, 0, ',', '.') }}</small>
                                    </div>
                                    <a href="{{ route('admin.bookings') }}" class="btn btn-sm btn-success rounded-pill">Konfirmasi</a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="d-flex justify-content-center align-items-center h-100">
                            <p class="text-muted text-center py-5">Tidak ada booking yang menunggu konfirmasi.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection