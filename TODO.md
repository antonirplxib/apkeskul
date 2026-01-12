# TODO: Membuat Dashboard Admin untuk Mengelola Guru, Eskul, dan Jadwal

## Langkah-langkah Implementasi

1. **Buat Model ExtracurricularActivity**
   - Buat model untuk menyimpan data kegiatan ekstrakurikuler
   - Tambahkan migration untuk tabel extracurricular_activities

2. **Buat Model Schedule**
   - Buat model untuk menyimpan jadwal kegiatan
   - Tambahkan migration untuk tabel schedules

3. **Buat Controller AdminDashboardController**
   - Buat controller untuk menangani operasi CRUD guru, eskul, dan jadwal
   - Tambahkan method untuk menambah, mengedit, dan menghapus data

4. **Tambahkan Routes untuk Admin Dashboard**
   - Tambahkan routes yang dilindungi middleware admin
   - Routes untuk mengelola guru, eskul, dan jadwal

5. **Buat Views untuk Admin Dashboard**
   - Buat view utama dashboard admin
   - Buat form untuk menambah guru
   - Buat form untuk menambah eskul
   - Buat form untuk menambah jadwal

6. **Update Dashboard Utama**
   - Tambahkan link ke dashboard admin khusus untuk admin

7. **Tambahkan Middleware Admin**
   - Pastikan hanya admin yang bisa mengakses dashboard ini

8. **Test dan Validasi**
   - Test semua fitur untuk memastikan berfungsi dengan baik
