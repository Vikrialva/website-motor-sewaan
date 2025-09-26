# Fitur Pengembalian Motor - Dokumentasi

## Overview
Fitur pengembalian motor memungkinkan penyewa untuk mengembalikan motor yang sudah disewa kapan saja, dan admin dapat mengkonfirmasi atau menolak pengembalian tersebut.

## Fitur yang Telah Dibuat

### 1. Model dan Database
- **Model Returns**: `app/Models/Returns.php`
- **Tabel returns** dengan kolom:
  - `booking_id`: ID booking terkait
  - `renter_id`: ID penyewa
  - `motor_id`: ID motor
  - `requested_at`: Tanggal permintaan pengembalian
  - `returned_at`: Tanggal dikonfirmasi (nullable)
  - `status`: pending/confirmed/rejected
  - `return_notes`: Catatan dari penyewa (nullable)
  - `admin_notes`: Catatan dari admin (nullable)
  - `confirmed_by`: ID admin yang mengkonfirmasi (nullable)

### 2. Controller
- **ReturnController**: `app/Http/Controllers/ReturnController.php`
  - `requestReturn()`: Request pengembalian dari penyewa
  - `confirmReturn()`: Konfirmasi/tolak pengembalian oleh admin
  - `adminIndex()`: Daftar pengembalian untuk admin
  - `adminShow()`: Detail pengembalian untuk admin
  - `renterIndex()`: Daftar pengembalian untuk penyewa

- **AdminController** (updated):
  - `getMotorReturn()`: Mendapatkan data return berdasarkan motor ID

### 3. Routes
```php
// Admin Routes
Route::get('/admin/returns', [ReturnController::class, 'adminIndex'])->name('admin.returns.index');
Route::get('/admin/returns/{return}', [ReturnController::class, 'adminShow'])->name('admin.returns.show');
Route::patch('/admin/returns/{return}/confirm', [ReturnController::class, 'confirmReturn'])->name('admin.returns.confirm');
Route::get('/admin/motors/{motor}/returns', [AdminController::class, 'getMotorReturn'])->name('admin.motors.returns');

// Renter Routes
Route::get('/renter/returns', [ReturnController::class, 'renterIndex'])->name('renter.returns.index');
Route::post('/renter/returns/{booking}', [ReturnController::class, 'requestReturn'])->name('renter.returns.request');
```

### 4. Views

#### Untuk Penyewa:
- **Dashboard Penyewa**: `resources/views/renter/dashboard.blade.php`
  - Tombol "Kembalikan" pada setiap booking aktif
  - Modal untuk mengajukan pengembalian dengan catatan opsional
  - Status badge untuk menunjukkan status pengembalian

#### Untuk Admin:
- **Halaman Motors**: `resources/views/admin/motors/index.blade.php`
  - Filter baru untuk status `rented` dan `return_requested`
  - Aksi konfirmasi/tolak pengembalian pada motor dengan status `return_requested`

- **Halaman Returns Index**: `resources/views/admin/returns/index.blade.php`
  - Daftar semua permintaan pengembalian
  - Filter berdasarkan status (pending/confirmed/rejected)
  - Aksi untuk konfirmasi/tolak pengembalian

- **Halaman Returns Detail**: `resources/views/admin/returns/show.blade.php`
  - Detail lengkap pengembalian
  - Informasi motor, penyewa, booking
  - Catatan dari penyewa dan admin
  - Tombol aksi untuk konfirmasi/tolak (jika masih pending)

## Flow Proses Pengembalian

### 1. Sisi Penyewa (Renter)
1. **Mengajukan Pengembalian**:
   - Penyewa masuk ke dashboard (`/renter/dashboard`)
   - Melihat booking aktif yang sedang berjalan
   - Klik tombol "Kembalikan" pada motor yang ingin dikembalikan
   - Isi catatan opsional dan submit permintaan

2. **Status Tracking**:
   - Setelah mengajukan, status booking menampilkan "Menunggu Konfirmasi Pengembalian"
   - Penyewa dapat melihat history pengembalian di `/renter/returns`

### 2. Sisi Admin
1. **Melihat Permintaan**:
   - Admin dapat melihat motor dengan status `return_requested` di `/admin/motors`
   - Atau melihat semua permintaan pengembalian di `/admin/returns`

2. **Memproses Permintaan**:
   - **Konfirmasi**: Motor status berubah ke `available`, booking status ke `completed`
   - **Tolak**: Motor status kembali ke `rented`, return status jadi `rejected`

## Status Flow

### Status Motor:
- `verified` → `rented` (saat booking dikonfirmasi)
- `rented` → `return_requested` (saat penyewa request return)
- `return_requested` → `available` (saat admin konfirmasi return)
- `return_requested` → `rented` (saat admin tolak return)

### Status Booking:
- `confirmed` → `completed` (saat return dikonfirmasi admin)

### Status Return:
- `pending` (saat penyewa request)
- `confirmed` (saat admin setujui)
- `rejected` (saat admin tolak)

## Fitur Tambahan

### JavaScript/AJAX
- Form submission menggunakan AJAX untuk UX yang lebih baik
- Sweet Alert untuk konfirmasi dan notifikasi
- Auto-reload halaman setelah aksi berhasil

### Validasi
- Tidak bisa request return jika sudah ada return pending
- Hanya booking dengan status `confirmed` yang bisa di-return
- Validasi catatan admin saat menolak pengembalian

### UI/UX
- Badge status yang jelas dan berwarna
- Modal yang informatif
- Loading state pada tombol
- Responsive design

## Testing
Untuk menguji fitur ini:

1. **Setup Data**:
   - Pastikan ada user dengan role admin dan renter
   - Ada motor yang sudah terverifikasi
   - Ada booking yang sudah dikonfirmasi

2. **Test Flow**:
   - Login sebagai renter → request return
   - Login sebagai admin → konfirmasi/tolak return
   - Cek perubahan status di database

3. **Test URL**:
   - Renter: `http://127.0.0.1:8000/renter/dashboard`
   - Admin Motors: `http://127.0.0.1:8000/admin/motors`
   - Admin Returns: `http://127.0.0.1:8000/admin/returns`

## Kesimpulan
Fitur pengembalian motor telah diimplementasi secara lengkap dengan flow yang jelas, validasi yang memadai, dan UI yang user-friendly. Fitur ini memungkinkan penyewa untuk mengembalikan motor kapan saja dan admin dapat mengelola pengembalian dengan mudah.