@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-danger text-white text-center py-4 rounded-top-4">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-user-shield me-2"></i>Login Administrator</h4>
                    <p class="mb-0 mt-1 opacity-75">Akses Khusus Administrator Sistem</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.login') }}">
                        @csrf
                        
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control rounded-3 @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" placeholder="admin@example.com" required>
                            <label for="email">Email Admin</label>
                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="form-floating mb-3">
                            <input type="password" class="form-control rounded-3 @error('password') is-invalid @enderror" 
                                   id="password" name="password" placeholder="Password" required>
                            <label for="password">Password</label>
                            @error('password')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-danger btn-lg rounded-pill fw-bold">
                                <i class="fas fa-sign-in-alt me-2"></i>Login sebagai Admin
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted mb-2">
                            <i class="fas fa-info-circle me-1"></i>
                            Halaman khusus administrator sistem
                        </p>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-home me-1"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection