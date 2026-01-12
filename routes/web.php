<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\InstrukturController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AbsensiController;
use App\Models\User;

Route::get('/', function () {
    return view('welcome-home');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginStore'])->name('login.store');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'registerStore'])->name('register.store');

// Admin registration: allow if no admin exists (first setup) OR current user is admin
Route::middleware(\App\Http\Middleware\EnsureAdmin::class)->group(function () {
    Route::get('/register/admin', [AuthController::class, 'registerAdmin'])->name('register.admin');
    Route::post('/register/admin', [AuthController::class, 'registerAdminStore'])->name('register.admin.store');
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
    // Kegiatan Routes
    Route::get('/kegiatan', [\App\Http\Controllers\ActivityController::class, 'index'])->name('activities.index');
    Route::get('/kegiatan/create', [\App\Http\Controllers\ActivityController::class, 'create'])->name('activities.create');
    Route::post('/kegiatan', [\App\Http\Controllers\ActivityController::class, 'store'])->name('activities.store');
    Route::get('/kegiatan/{id}', [\App\Http\Controllers\ActivityController::class, 'show'])->name('activities.show');
    Route::get('/kegiatan/{id}/edit', [\App\Http\Controllers\ActivityController::class, 'edit'])->name('activities.edit');
    Route::put('/kegiatan/{id}', [\App\Http\Controllers\ActivityController::class, 'update'])->name('activities.update');
    Route::delete('/kegiatan/{id}', [\App\Http\Controllers\ActivityController::class, 'destroy'])->name('activities.destroy');
    
    // Peserta Routes
    Route::get('/peserta', [\App\Http\Controllers\ParticipantController::class, 'index'])->name('participants.index');
    Route::get('/peserta/{id}', [\App\Http\Controllers\ParticipantController::class, 'show'])->name('participants.show');
    
    // Penilaian Routes
    Route::get('/penilaian', [\App\Http\Controllers\GradeController::class, 'index'])->name('grades.index');
    Route::get('/penilaian/create', [\App\Http\Controllers\GradeController::class, 'create'])->name('grades.create');
    Route::post('/penilaian', [\App\Http\Controllers\GradeController::class, 'store'])->name('grades.store');
    Route::get('/penilaian/{id}', [\App\Http\Controllers\GradeController::class, 'show'])->name('grades.show');
    Route::get('/penilaian/{id}/edit', [\App\Http\Controllers\GradeController::class, 'edit'])->name('grades.edit');
    Route::put('/penilaian/{id}', [\App\Http\Controllers\GradeController::class, 'update'])->name('grades.update');
    Route::delete('/penilaian/{id}', [\App\Http\Controllers\GradeController::class, 'destroy'])->name('grades.destroy');
    Route::get('/penilaian/export/excel', [\App\Http\Controllers\GradeController::class, 'export'])->name('grades.export');
    
    // Jadwal Routes
    Route::get('/jadwal', [\App\Http\Controllers\ScheduleController::class, 'index'])->name('schedules.index');
    Route::get('/jadwal/{id}', [\App\Http\Controllers\ScheduleController::class, 'show'])->name('schedules.show');
    
    // Laporan Routes
    Route::get('/laporan', [\App\Http\Controllers\ReportController::class, 'index'])->name('reports.index');
    Route::get('/laporan/{id}', [\App\Http\Controllers\ReportController::class, 'show'])->name('reports.show');
    
    // Profile Routes
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    
    // Help & FAQ Routes
    Route::get('/bantuan', [\App\Http\Controllers\HelpController::class, 'index'])->name('help.index');
    
    // Enrollment Routes
    Route::get('/daftar-eskul', [\App\Http\Controllers\EnrollmentController::class, 'index'])->name('enrollments.index');
    Route::get('/daftar-eskul/create', [\App\Http\Controllers\EnrollmentController::class, 'create'])->name('enrollments.create');
    Route::post('/daftar-eskul', [\App\Http\Controllers\EnrollmentController::class, 'store'])->name('enrollments.store');
    Route::delete('/daftar-eskul/{id}', [\App\Http\Controllers\EnrollmentController::class, 'destroy'])->name('enrollments.destroy');
    
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Absensi Routes - Admin and Instruktur only
    Route::prefix('absensi')->name('absensi.')->middleware('role:admin,instruktur')->group(function () {
        Route::get('/', [AbsensiController::class, 'index'])->name('index');
        Route::get('/create', [AbsensiController::class, 'create'])->name('create');
        Route::post('/', [AbsensiController::class, 'store'])->name('store');
        Route::post('/bulk', [AbsensiController::class, 'bulkStore'])->name('bulk.store');
        Route::get('/{absensi}/edit', [AbsensiController::class, 'edit'])->name('edit');
        Route::put('/{absensi}', [AbsensiController::class, 'update'])->name('update');
        Route::delete('/{absensi}', [AbsensiController::class, 'destroy'])->name('destroy');
        Route::get('/report', [AbsensiController::class, 'report'])->name('report');
    });
    
    // Role-based Routes
    Route::prefix('siswa')->name('siswa.')->middleware('role:siswa')->group(function () {
        Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
        Route::get('/absen', [SiswaController::class, 'lihatAbsen'])->name('absen');
        Route::get('/nilai', [SiswaController::class, 'lihatNilai'])->name('nilai');
        Route::get('/cetak-nilai', [SiswaController::class, 'cetakNilai'])->name('cetak-nilai');
        Route::get('/ekskul', [SiswaController::class, 'daftarEkskul'])->name('ekskul');
    });

    Route::prefix('instruktur')->name('instruktur.')->middleware('role:instruktur')->group(function () {
        Route::get('/dashboard', [InstrukturController::class, 'dashboard'])->name('dashboard');
        Route::get('/absen', [InstrukturController::class, 'absen'])->name('absen');
        Route::get('/input-nilai', [InstrukturController::class, 'inputNilai'])->name('input-nilai');
        Route::get('/cetak-nilai-ekskul', [InstrukturController::class, 'cetakNilaiPerEkskul'])->name('cetak-nilai-ekskul');
        Route::get('/registrasi-ekskul', [InstrukturController::class, 'lihatRegistrasiEkskul'])->name('registrasi-ekskul');
        Route::get('/setujui-ekskul', [InstrukturController::class, 'setujuiEkskul'])->name('setujui-ekskul');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'manageUsers'])->name('users');
        Route::get('/manage-ekskul', [AdminController::class, 'manageEkskul'])->name('manage-ekskul');
        Route::get('/manage-absen', [AdminController::class, 'manageAbsen'])->name('manage-absen');
        Route::get('/manage-nilai', [AdminController::class, 'manageNilai'])->name('manage-nilai');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::post('/siswa', [AdminController::class, 'storeSiswa'])->name('siswa.store');
        Route::put('/siswa/{user}', [AdminController::class, 'updateSiswa'])->name('siswa.update');
        Route::delete('/siswa/{user}', [AdminController::class, 'destroySiswa'])->name('siswa.destroy');
    });
    
    // Admin Routes - only accessible to authenticated admins
    Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\EnsureAdmin::class)->group(function () {
        Route::get('/dashboard', function () {
            return redirect()->route('dashboard');
        })->name('dashboard');
        Route::get('/teachers', [\App\Http\Controllers\AdminDashboardController::class, 'teachersIndex'])->name('teachers.index');
        Route::post('/teachers', [\App\Http\Controllers\AdminDashboardController::class, 'storeTeacher'])->name('teachers.store');
        Route::get('/teachers/{id}/edit', [\App\Http\Controllers\AdminDashboardController::class, 'editTeacher'])->name('teachers.edit');
        Route::put('/teachers/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'updateTeacher'])->name('teachers.update');
        Route::delete('/teachers/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'destroyTeacher'])->name('teachers.destroy');
        Route::post('/schedules', [\App\Http\Controllers\AdminDashboardController::class, 'storeSchedule'])->name('schedules.store');
        Route::get('/schedules/{id}/edit', [\App\Http\Controllers\AdminDashboardController::class, 'editSchedule'])->name('schedules.edit');
        Route::put('/schedules/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'updateSchedule'])->name('schedules.update');
        Route::delete('/schedules/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'destroySchedule'])->name('schedules.destroy');

        Route::get('/codes', [\App\Http\Controllers\AdminCodeController::class, 'index'])->name('codes.index');
        Route::post('/codes/generate', [\App\Http\Controllers\AdminCodeController::class, 'generate'])->name('codes.generate');
        Route::delete('/codes/{id}', [\App\Http\Controllers\AdminCodeController::class, 'destroy'])->name('codes.destroy');

        // Enrollment admin routes
        Route::get('/enrollments', [\App\Http\Controllers\EnrollmentController::class, 'adminList'])->name('enrollments.admin-list');
        Route::post('/enrollments/{id}/approve', [\App\Http\Controllers\EnrollmentController::class, 'approve'])->name('enrollments.approve');
        Route::post('/enrollments/{id}/reject', [\App\Http\Controllers\EnrollmentController::class, 'reject'])->name('enrollments.reject');
    });
});
