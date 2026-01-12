# Sistem Hak Akses Aplikasi Eskul

## Ringkasan
Sistem hak akses telah berhasil dibuat dengan 3 role: **siswa**, **instruktur**, dan **admin**.

## Role dan Permissions

### 🔵 Siswa
- **Dashboard**: `/siswa/dashboard`
- **Lihat Absen**: `/siswa/absen`
- **Lihat Nilai**: `/siswa/nilai`
- **Cetak Nilai**: `/siswa/cetak-nilai`
- **Daftar Ekskul**: `/siswa/ekskul`

### 🟢 Instruktur
- **Dashboard**: `/instruktur/dashboard`
- **Absen Siswa**: `/instruktur/absen`
- **Input Nilai**: `/instruktur/input-nilai`
- **Cetak Nilai per Ekskul**: `/instruktur/cetak-nilai-ekskul`
- **Lihat Registrasi Ekskul**: `/instruktur/registrasi-ekskul`
- **Setujui Ekskul**: `/instruktur/setujui-ekskul`

### 🔴 Admin (Akses Penuh)
- **Dashboard**: `/admin/dashboard`
- **Kelola Users**: `/admin/users`
- **Kelola Ekskul**: `/admin/manage-ekskul`
- **Kelola Absen**: `/admin/manage-absen`
- **Kelola Nilai**: `/admin/manage-nilai`
- **Laporan**: `/admin/reports`
- **Akses View Siswa & Instruktur**: Admin dapat mengakses semua menu role lain

## Fitur Keamanan
- ✅ Role-based middleware protection
- ✅ Route protection dengan `role:siswa|instruktur|admin`
- ✅ User model dengan role checking methods
- ✅ Auto-redirect ke login jika belum authenticated
- ✅ 403 Forbidden jika akses tidak sah

## Setup Awal
1. Jalankan migration: `php artisan migrate`
2. Seed admin user: `php artisan db:seed --class=AdminSeeder`
3. Login dengan:
   - Email: `admin@eskul.com`
   - Password: `password`

## Struktur File
- **Middleware**: `app/Http/Middleware/RoleMiddleware.php`
- **Controllers**: `app/Http/Controllers/{Siswa,Instruktur,Admin}Controller.php`
- **Views**: `resources/views/{siswa,instruktur,admin}/`
- **Routes**: `routes/web.php` (role-based routes)
- **Model**: `app/Models/User.php` (dengan role methods)

## Cara Menggunakan
1. Register user baru dengan role yang sesuai
2. Login sesuai role
3. Akses dashboard sesuai role:
   - Siswa: `/siswa/dashboard`
   - Instruktur: `/instruktur/dashboard`
   - Admin: `/admin/dashboard`

Sistem siap digunakan! 🎉
