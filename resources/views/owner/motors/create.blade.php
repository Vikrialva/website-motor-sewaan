@extends('layouts.app')

@section('title', 'Daftarkan Motor Baru')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <a href="{{ route('owner.motors') }}" class="btn btn-outline-secondary btn-sm me-3">
                                <i class="fas fa-arrow-left me-1"></i>Kembali
                            </a>
                            <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Daftarkan Motor Baru</h4>
                        </div>
                        <a href="{{ route('owner.dashboard') }}" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {{-- fungsi buat form create motor by vikrii --}}
                    <form method="POST" action="{{ route('owner.motors.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="brand" class="form-label">Merk Motor</label>
                                    <input type="text" class="form-control @error('brand') is-invalid @enderror" 
                                           id="brand" name="brand" value="{{ old('brand') }}" required>
                                    @error('brand')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="model" class="form-label">Model Motor</label>
                                    <input type="text" class="form-control @error('model') is-invalid @enderror" 
                                           id="model" name="model" value="{{ old('model') }}" required>
                                    @error('model')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="year" class="form-label">Tahun</label>
                                    <input type="number" class="form-control @error('year') is-invalid @enderror" 
                                           id="year" name="year" value="{{ old('year') }}" 
                                           min="2000" max="{{ date('Y') }}" required>
                                    @error('year')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="type_cc" class="form-label">Kapasitas Mesin</label>
                                    <select class="form-select @error('type_cc') is-invalid @enderror" id="type_cc" name="type_cc" required>
                                        <option value="">Pilih CC</option>
                                        <option value="100" {{ old('type_cc') == '100' ? 'selected' : '' }}>100cc</option>
                                        <option value="125" {{ old('type_cc') == '125' ? 'selected' : '' }}>125cc</option>
                                        <option value="150" {{ old('type_cc') == '150' ? 'selected' : '' }}>150cc</option>
                                    </select>
                                    @error('type_cc')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="license_plate" class="form-label">Nomor Plat</label>
                                    <input type="text" class="form-control @error('license_plate') is-invalid @enderror" 
                                           id="license_plate" name="license_plate" value="{{ old('license_plate') }}" 
                                           placeholder="Contoh: B 1234 XYZ" required>
                                    @error('license_plate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="base_price" class="form-label">Harga Dasar (per hari)</label>
                                    <div class="input-group">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" class="form-control @error('base_price') is-invalid @enderror" 
                                               id="base_price" name="base_price" value="{{ old('base_price') }}" 
                                               min="0" step="1000" required>
                                    </div>
                                    @error('base_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Foto Motor</label>
                            <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" name="photo" accept="image/*">
                            <div class="form-text">Format: JPG, PNG. Maksimal 2MB.</div>
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="documents" class="form-label">Dokumen Pendukung</label>
                            <input type="file" class="form-control @error('documents.*') is-invalid @enderror" 
                                   id="documents" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                            <div class="form-text">STNK, BPKB, dll. Format: PDF, JPG, PNG. Maksimal 5MB per file.</div>
                            @error('documents.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="alert alert-info">
                            <p class="mb-2">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Catatan:</strong> Motor yang didaftarkan akan diverifikasi oleh admin sebelum dapat disewakan.
                            </p>    
                            <p>
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Catatan:</strong> Lampirkan dokumen pendukung seperti STNK dan BPKB untuk mempercepat proses verifikasi.
                            </p>
                        </div>
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('owner.motors') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Daftarkan Motor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // image sebelum upload
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        // Preview image logic can be added here
        console.log('Selected file:', file.name);
    }
});
</script>
@endsection