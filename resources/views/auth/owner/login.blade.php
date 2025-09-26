@extends('layouts.app')

@section('title', 'Login Pemilik')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top-4">
                    <h4 class="mb-0 fw-bold"><i class="fas fa-user-tie me-2"></i>Login Pemilik</h4>
                    <p class="mb-0 mt-1 opacity-75">Masuk sebagai Pemilik Motor</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('owner.login') }}">
                        @csrf
                        
                        <div class="form-floating mb-3">
                            <input type="email" class="form-control rounded-3 @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" placeholder="pemilik@example.com" required>
                            <label for="email">Email Pemilik</label>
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
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold">
                                <i class="fas fa-sign-in-alt me-2"></i>Login sebagai Pemilik
                            </button>
                        </div>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted mb-2">Login sebagai role lain:</p>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('renter.login') }}" class="btn btn-outline-success btn-sm">Penyewa</a>
                        </div>
                        <p class="text-muted mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold">Daftar disini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection