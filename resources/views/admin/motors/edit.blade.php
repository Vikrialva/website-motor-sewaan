@extends('layouts.adminbar')

@section('title', 'Edit Motor - Admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.motors') }}" class="btn btn-outline-secondary me-3">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
            <h1 class="h3 mb-0 text-dark fw-bold">
                <i class="fas fa-edit me-2 text-warning"></i>Edit Motor
            </h1>
        </div>
        <a href="{{ route('admin.motors.show', $motor->id) }}" class="btn btn-outline-info">
            <i class="fas fa-eye me-2"></i>Lihat Detail
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-motorcycle me-2 text-primary"></i>
                        Informasi Motor
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.motors.update', $motor->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        
                        <div class="row">
                            <!-- Brand -->
                            <div class="col-md-6 mb-3">
                                <label for="brand" class="form-label fw-bold">Merk Motor *</label>
                                <input type="text" 
                                       class="form-control @error('brand') is-invalid @enderror" 
                                       id="brand" 
                                       name="brand" 
                                       value="{{ old('brand', $motor->brand) }}" 
                                       required>
                                @error('brand')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Model -->
                            <div class="col-md-6 mb-3">
                                <label for="model" class="form-label fw-bold">Model Motor</label>
                                <input type="text" 
                                       class="form-control @error('model') is-invalid @enderror" 
                                       id="model" 
                                       name="model" 
                                       value="{{ old('model', $motor->model) }}">
                                @error('model')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Year -->
                            <div class="col-md-4 mb-3">
                                <label for="year" class="form-label fw-bold">Tahun *</label>
                                <input type="number" 
                                       class="form-control @error('year') is-invalid @enderror" 
                                       id="year" 
                                       name="year" 
                                       value="{{ old('year', $motor->year) }}" 
                                       min="1900" 
                                       max="{{ date('Y') + 1 }}" 
                                       required>
                                @error('year')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- CC -->
                            <div class="col-md-6 mb-3">
                                <label for="cc" class="form-label fw-bold">CC *</label>
                                <select class="form-select @error('cc') is-invalid @enderror" 
                                        id="cc" 
                                        name="cc" 
                                        required>
                                    <option value="">Pilih CC</option>
                                    <option value="100" {{ old('cc', $motor->type_cc) == '100' ? 'selected' : '' }}>100 CC</option>
                                    <option value="125" {{ old('cc', $motor->type_cc) == '125' ? 'selected' : '' }}>125 CC</option>
                                    <option value="150" {{ old('cc', $motor->type_cc) == '150' ? 'selected' : '' }}>150 CC</option>
                                </select>
                                @error('cc')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Plate Number -->
                            <div class="col-md-6 mb-3">
                                <label for="plate_number" class="form-label fw-bold">Nomor Plat</label>
                                <input type="text" 
                                       class="form-control @error('plate_number') is-invalid @enderror" 
                                       id="plate_number" 
                                       name="plate_number" 
                                       value="{{ old('plate_number', $motor->license_plate ?? $motor->plate_number) }}" 
                                       placeholder="Opsional - kosongkan jika tidak ingin mengubah">
                                @error('plate_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Photo -->
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="photo" class="form-label fw-bold">Foto Motor</label>
                                <input type="file" 
                                       class="form-control @error('photo') is-invalid @enderror" 
                                       id="photo" 
                                       name="photo" 
                                       accept="image/*">
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <div class="form-text">Kosongkan jika tidak ingin mengubah foto</div>
                            </div>
                        </div>

                        <!-- Rental Rates Section -->
                        <div class="border-top pt-4 mt-4">
                            <h6 class="fw-bold text-dark mb-3">
                                <i class="fas fa-money-bill-wave me-2 text-success"></i>
                                Tarif Sewa
                            </h6>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="daily_rate" class="form-label fw-bold">Tarif Harian (Rp)</label>
                                    <input type="number" 
                                           class="form-control @error('daily_rate') is-invalid @enderror" 
                                           id="daily_rate" 
                                           name="daily_rate" 
                                           value="{{ old('daily_rate', $motor->rentalRate->daily_rate ?? '') }}" 
                                           min="0">
                                    @error('daily_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="weekly_rate" class="form-label fw-bold">Tarif Mingguan (Rp)</label>
                                    <input type="number" 
                                           class="form-control @error('weekly_rate') is-invalid @enderror" 
                                           id="weekly_rate" 
                                           name="weekly_rate" 
                                           value="{{ old('weekly_rate', $motor->rentalRate->weekly_rate ?? '') }}" 
                                           min="0">
                                    @error('weekly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-3">
                                    <label for="monthly_rate" class="form-label fw-bold">Tarif Bulanan (Rp)</label>
                                    <input type="number" 
                                           class="form-control @error('monthly_rate') is-invalid @enderror" 
                                           id="monthly_rate" 
                                           name="monthly_rate" 
                                           value="{{ old('monthly_rate', $motor->rentalRate->monthly_rate ?? '') }}" 
                                           min="0">
                                    @error('monthly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="border-top pt-4 mt-4">
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                                </button>
                                <a href="{{ route('admin.motors') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Motor Info Card -->
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom">
                    <h6 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-info-circle me-2 text-info"></i>
                        Informasi Motor
                    </h6>
                </div>
                <div class="card-body">
                    <!-- Current Photo -->
                    @if($motor->photo)
                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Saat Ini</label>
                            <img src="{{ Storage::url($motor->photo) }}" 
                                 alt="{{ $motor->brand }} {{ $motor->model }}" 
                                 class="img-fluid rounded border">
                        </div>
                    @endif

                    <!-- Owner Info -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Pemilik</label>
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <div class="fw-bold">{{ $motor->owner->name }}</div>
                                <small class="text-muted">{{ $motor->owner->email }}</small>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <div>
                            @switch($motor->status)
                                @case('pending')
                                    <span class="badge bg-warning text-dark">
                                        <i class="fas fa-hourglass-half me-1"></i>Menunggu Verifikasi
                                    </span>
                                    @break
                                @case('verified')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Terverifikasi
                                    </span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Ditolak
                                    </span>
                                    @break
                                @default
                                    <span class="badge bg-secondary">{{ ucfirst($motor->status) }}</span>
                            @endswitch
                        </div>
                    </div>

                    <!-- Registered Date -->
                    <div class="mb-0">
                        <label class="form-label fw-bold">Tanggal Daftar</label>
                        <div class="text-muted">{{ $motor->created_at->format('d M Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-sm {
    width: 40px;
    height: 40px;
}

.card {
    border-radius: 0.75rem;
}

.form-control:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25);
}

.btn {
    border-radius: 0.5rem;
}
</style>
@endsection