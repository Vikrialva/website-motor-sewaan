@extends('layouts.app')

@section('title', 'Selamat Datang - Persewaan Motor')

@section('content')
<div class="container py-5 my-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="text-center mb-5">
                <h1 class="display-3 fw-bolder text-dark mb-3 animate__animated animate__fadeInDown">
                    <i class="fas fa-motorcycle me-3 text-warning"></i>RYDE
                </h1>
                <p class="lead text-secondary animate__animated animate__fadeInUp">Sistem Persewaan Motor Online Terbaik. Pilih akses masuk Anda.</p>
            </div>
            
            <div class="row g-4 justify-content-center">
                
                <div class="col-md-5 animate__animated animate__fadeInLeft">
                    <div class="card h-100 border-0 shadow-lg custom-card">
                        <div class="card-header bg-dark text-white text-center py-4 rounded-top-2">
                            <i class="fas fa-motorcycle fa-4x mb-3 text-warning"></i>
                            <h3 class="fw-bold mb-0 text-uppercase">PEMILIK (OWNER)</h3>
                        </div>
                        <div class="card-body text-center p-4">
                            <p class="text-muted mb-4">Daftarkan aset motor Anda dan kelola semua transaksi rental.</p>
                            <ul class="list-unstyled text-start mb-4 text-secondary">
                                <li><i class="fas fa-check-circle text-success me-2"></i>Daftarkan Motor Baru</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Atur Harga & Ketersediaan</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Pantau Laporan Pendapatan</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Validasi Pengembalian</li>
                            </ul>
                            <a href="{{ route('owner.login') }}" class="btn btn-warning btn-lg w-100 rounded-pill fw-bold text-dark">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk Sebagai Pemilik
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-md-5 animate__animated animate__fadeInRight">
                    <div class="card h-100 border-0 shadow-lg custom-card">
                        <div class="card-header bg-info text-white text-center py-4 rounded-top-2">
                            <i class="fas fa-user fa-4x mb-3 text-white"></i>
                            <h3 class="fw-bold mb-0 text-uppercase">PENYEWA (RENTER)</h3>
                        </div>
                        <div class="card-body text-center p-4">
                            <p class="text-muted mb-4">Sewa motor terbaik untuk kebutuhan perjalanan dan eksplorasi Anda.</p>
                            <ul class="list-unstyled text-start mb-4 text-secondary">
                                <li><i class="fas fa-check-circle text-success me-2"></i>Cari Motor Populer</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Pemesanan Cepat (Booking)</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Pembayaran Aman Online</li>
                                <li><i class="fas fa-check-circle text-success me-2"></i>Pengembalian Mudah</li>
                            </ul>
                            <a href="{{ route('renter.login') }}" class="btn btn-info btn-lg w-100 rounded-pill fw-bold text-white">
                                <i class="fas fa-sign-in-alt me-2"></i>Masuk Sebagai Penyewa
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-5 animate__animated animate__fadeInUp">
                <p class="text-dark fs-5">Belum punya akun? 
                    <a href="{{ route('register') }}" class="text-warning text-decoration-none fw-bolder hover-underline-animation">
                        Daftar Gratis di Sini!
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Tambahkan bagian CSS dan JS untuk animasi di layouts/app.blade.php Anda --}}
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/> --}}

<style>
/* Custom Style untuk Card dan Efek Hover */
.custom-card {
    transition: all 0.3s ease-in-out;
    border-radius: 1rem !important;
}

.custom-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 1rem 3rem rgba(0,0,0,.175)!important; /* Efek shadow lebih kuat saat hover */
}

/* Efek Garis Bawah pada link Daftar */
.hover-underline-animation {
  display: inline-block;
  position: relative;
}

.hover-underline-animation:after {
  content: '';
  position: absolute;
  width: 100%;
  transform: scaleX(0);
  height: 2px;
  bottom: 0;
  left: 0;
  background-color: #ffc107; /* Warna warning (kuning) */
  transform-origin: bottom right;
  transition: transform 0.25s ease-out;
}

.hover-underline-animation:hover:after {
  transform: scaleX(1);
  transform-origin: bottom left;
}
</style>

---

<section id="koleksi" class="py-5 bg-dark text-white">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="text-4xl font-extrabold mb-12 text-gray-100 border-b-4 border-warning inline-block pb-1">Koleksi Motor Populer</h2>
        </div>
        
        <div class="row justify-content-center g-4">
            
            <div class="col-md-4">
                <div class="bg-secondary p-4 rounded-xl shadow-xl card-hover-effect">
                    <img src="{{ asset('images/motor1.jpg') }}" alt="Motor Sport" class="rounded-lg mb-4 w-full h-48 object-cover object-center">
                    <h3 class="text-2xl font-bold text-warning mb-2">Sport 250cc 🔥</h3>
                    <p class="text-gray-400 mb-4">Rasakan adrenalin kecepatan. Motor ideal untuk perjalanan jarak jauh yang menantang.</p>
                    <a href="#" class="text-warning font-semibold hover:text-orange-300 transition duration-150">Lihat Detail &rarr;</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-secondary p-4 rounded-xl shadow-xl card-hover-effect">
                    <img src="{{ asset('images/motor2.jpg') }}" alt="Motor Matic" class="rounded-lg mb-4 w-full h-48 object-cover object-center">
                    <h3 class="text-2xl font-bold text-warning mb-2">Matic Premium 🛵</h3>
                    <p class="text-gray-400 mb-4">Kenyamanan maksimal di perkotaan. Desain elegan, irit, dan mudah dikendarai.</p>
                    <a href="#" class="text-warning font-semibold hover:text-orange-300 transition duration-150">Lihat Detail &rarr;</a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="bg-secondary p-4 rounded-xl shadow-xl card-hover-effect">
                    <img src="{{ asset('images/motor3.jpg') }}" alt="Motor Trail" class="rounded-lg mb-4 w-full h-48 object-cover object-center">
                    <h3 class="text-2xl font-bold text-warning mb-2">Adventure Trail 🌲</h3>
                    <p class="text-gray-400 mb-4">Taklukkan segala medan. Motor petualang yang siap menemani eksplorasi *off-road* Anda.</p>
                    <a href="#" class="text-warning font-semibold hover:text-orange-300 transition duration-150">Lihat Detail &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
/* Style tambahan untuk bagian Koleksi Motor (jika menggunakan Tailwind/Custom CSS) */
/* Catatan: Untuk menggunakan kelas Tailwind (text-4xl, font-extrabold, dll.), pastikan Anda telah mengintegrasikan Tailwind dalam proyek Laravel Anda */
.card-hover-effect {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card-hover-effect:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 20px rgba(255, 193, 7, 0.3); /* Shadow dengan warna warning */
}

/* Jika Anda tidak menggunakan Tailwind, Anda bisa mengganti ini dengan kelas Bootstrap atau CSS murni */
.bg-secondary {
    background-color: #343a40 !important; /* Darker background for card */
}
</style>

@endsection