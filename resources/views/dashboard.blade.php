<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Aplikasi Eskul</title>
            
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
            * { margin: 0; padding: 0; box-sizing: border-box; }
            html { font-family: 'Inter', system-ui, sans-serif; }
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                color: #222;
                -webkit-font-smoothing:antialiased;
                -moz-osx-font-smoothing:grayscale;
            }

            .navbar {
                background: rgba(255,255,255,0.06);
                padding: 18px 36px;
                backdrop-filter: blur(8px);
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px solid rgba(255,255,255,0.06);
                color: #fff;
            }

            .logo { font-size: 24px; font-weight: 700; color: #fff; }
            .nav-right { display: flex; gap: 18px; align-items: center; }
            .user-name { color: rgba(255,255,255,0.9); font-size: 14px; }
            .btn-logout { padding: 8px 14px; background: rgba(255,255,255,0.12); color: #fff; border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; cursor: pointer; }
            .btn-logout:hover { background: rgba(255,255,255,0.18); }

            .container { max-width: 1200px; margin: 40px auto; padding: 24px; }

            .welcome-card {
                background: linear-gradient(135deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
                border-radius: 16px;
                padding: 36px;
                text-align: center;
                box-shadow: 0 10px 30px rgba(0,0,0,0.18);
                border: 1px solid rgba(255,255,255,0.05);
                color: #fff;
                margin-bottom: 28px;
            }

            .welcome-card h1 { font-size: 34px; margin-bottom: 8px; color: #fff; }
            .welcome-card p { color: rgba(255,255,255,0.85); font-size: 15px; }

            .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 24px; }

            .card {
                background: rgba(255,255,255,0.06);
                border-radius: 12px;
                padding: 22px;
                box-shadow: 0 8px 24px rgba(0,0,0,0.18);
                border: 1px solid rgba(255,255,255,0.04);
                color: #fff;
                min-height: 120px;
                display: flex;
                flex-direction: column;
                justify-content: space-between;
            }

            .card-icon { font-size: 42px; margin-bottom: 12px; }
            .card h3 { font-size: 18px; margin-bottom: 8px; color: #fff; }
            .card p { color: rgba(255,255,255,0.8); font-size: 14px; line-height: 1.5; }

            .card a {
                display: inline-block;
                margin-top: 12px;
                padding: 8px 14px;
                background: linear-gradient(135deg, #7c8cff 0%, #9a6bff 100%);
                color: #fff;
                text-decoration: none;
                border-radius: 8px;
                font-size: 13px;
                font-weight: 600;
            }

            .card a:hover { transform: translateY(-3px); }

            @media (max-width: 640px) {
                .navbar { padding: 14px; }
                .container { padding: 16px; }
                .welcome-card { padding: 24px; }
            }
        </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">🎭 ESKUL</div>
        <div class="nav-right">
            <span class="user-name">Selamat datang, {{ auth()->user()->name }}!</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-card">
            <h1>Selamat datang di Aplikasi ESKUL</h1>
            <p>Kelola kegiatan ekstrakurikuler sekolah dengan mudah dan efisien</p>
        </div>

        <div class="grid">
            <div class="card">
                <div class="card-icon">📋</div>
                <h3>Daftar Kegiatan</h3>
                <p>Lihat daftar lengkap semua kegiatan ekstrakurikuler yang tersedia di sekolah.</p>
                <a href="{{ route('activities.index') }}">Lihat Kegiatan</a>
            </div>

            <div class="card">
                <div class="card-icon">🧑‍🏫</div>
                <h3>Guru</h3>
                <p>Tambah dan kelola data guru ekstrakurikuler (Nama, NIP, Eskul).</p>
                @if(Route::has('admin.teachers.index') && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.teachers.index') }}">Kelola Guru</a>
                @else
                    <a href="javascript:void(0)" style="opacity: 0.6; cursor: not-allowed;">Kelola Guru</a>
                @endif
            </div>

            <div class="card">
                <div class="card-icon">👥</div>
                <h3>Daftar Peserta</h3>
                <p>Kelola dan pantau daftar peserta untuk setiap kegiatan ekstrakurikuler.</p>
                <a href="{{ route('participants.index') }}">Kelola Peserta</a>
            </div>

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'instruktur')
            <div class="card" style="background: linear-gradient(135deg, rgba(34, 197, 94, 0.1), rgba(34, 197, 94, 0.05)); border: 1px solid rgba(34, 197, 94, 0.3);">
                <div class="card-icon">✅</div>
                <h3>Absensi Siswa</h3>
                <p>Merekam kehadiran siswa pada setiap kegiatan ekstrakurikuler.</p>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.manage-absen') }}">Kelola Absensi</a>
                @else
                    <a href="{{ route('instruktur.absen') }}">Input Absensi</a>
                @endif
            </div>
            @endif

            <div class="card">
                <div class="card-icon">📊</div>
                <h3>Laporan & Statistik</h3>
                <p>Dapatkan laporan lengkap dan statistik partisipasi peserta per kegiatan.</p>
                <a href="{{ route('reports.index') }}">Lihat Laporan</a>
            </div>

            <div class="card">
                <div class="card-icon">⭐</div>
                <h3>Penilaian ESKUL</h3>
                <p>Lihat nilai penilaian Anda dari kegiatan ekstrakurikuler dan cetak ke Excel.</p>
                <a href="{{ route('grades.index') }}">Lihat Penilaian</a>
            </div>

            <div class="card">
                <div class="card-icon">🎓</div>
                <h3>Daftar Kegiatan Eskul</h3>
                <p>Daftar ke kegiatan ekstrakurikuler. Maksimal 4 kegiatan per orang dengan persetujuan admin.</p>
                <a href="{{ route('enrollments.index') }}">Lihat Pendaftaran</a>
            </div>

            <div class="card">
                <div class="card-icon">⚙️</div>
                <h3>Pengaturan Profil</h3>
                <p>Update informasi profil, email, dan password akun Anda.</p>
                <a href="{{ route('profile.edit') }}">Pengaturan</a>
            </div>

            @if(auth()->user()->role === 'admin')
                <div class="card" style="background: linear-gradient(135deg, rgba(249, 115, 22, 0.1), rgba(249, 115, 22, 0.05)); border: 1px solid rgba(249, 115, 22, 0.3);">
                    <div class="card-icon">📬</div>
                    <h3>Terima Pendaftaran Eskul</h3>
                    <p>Kelola dan setujui/tolak permintaan pendaftaran kegiatan ekstrakurikuler dari siswa.</p>
                    @php
                        $pendingCount = \App\Models\Enrollment::where('status', 'pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <div style="background: rgba(239, 68, 68, 0.3); color: #fca5a5; padding: 8px 12px; border-radius: 6px; margin: 8px 0; font-size: 13px; font-weight: 600;">
                            ⚠️ {{ $pendingCount }} pendaftaran menunggu persetujuan
                        </div>
                    @endif
                    <a href="{{ route('admin.enrollments.admin-list') }}">Kelola Pendaftaran</a>
                </div>

                <div class="card" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(59, 130, 246, 0.05)); border: 1px solid rgba(59, 130, 246, 0.3); cursor: pointer;" onclick="openModal()">
                    <div class="card-icon">👨‍🎓</div>
                    <h3>Tambah Siswa</h3>
                    <p>Tambahkan siswa baru dengan email, NIS, dan password.</p>
                    <a href="javascript:void(0)" onclick="event.stopPropagation(); openModal();">Tambah Siswa</a>
                    <br>
                    <a href="{{ route('admin.users') }}" style="display:inline-block; margin-top:8px; font-size:12px; color:#bfdbfe; text-decoration:underline;" onclick="event.stopPropagation();">Lihat Tabel Siswa</a>
                </div>
            @endif

            {{-- admin cards moved to top --}}
        </div>

        @if(auth()->user()->role === 'admin')
        <!-- Modal Tambah Siswa -->
        <div id="siswaModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
            <div style="background: rgba(255,255,255,0.95); border-radius: 16px; padding: 32px; max-width: 500px; width: 90%; max-height: 90vh; overflow-y: auto; position: relative;">
                <button onclick="closeModal()" style="position: absolute; top: 16px; right: 16px; background: none; border: none; font-size: 24px; cursor: pointer; color: #666;">&times;</button>
                
                <h2 style="margin-bottom: 24px; color: #333;">Tambah Siswa Baru</h2>
                
                @if ($errors->any())
                    <div style="background: #fee; color: #c33; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                        <strong>Terjadi kesalahan:</strong>
                        <ul style="margin-top: 8px; margin-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('success'))
                    <div style="background: #efe; color: #3c3; padding: 12px; border-radius: 8px; margin-bottom: 20px;">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.siswa.store') }}" method="POST">
                    @csrf
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">Email</label>
                        <input type="email" name="email" required 
                               style="width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px;"
                               value="{{ old('email') }}" placeholder="contoh@email.com">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">NIS</label>
                        <input type="text" name="nis" required 
                               style="width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px;"
                               value="{{ old('nis') }}" placeholder="Nomor Induk Siswa">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">Kelas</label>
                        <input type="text" name="class" 
                               style="width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px;"
                               value="{{ old('class') }}" placeholder="Contoh: 10A, 11B, 12C">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">Jurusan</label>
                        <input type="text" name="jurusan" 
                               style="width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px;"
                               value="{{ old('jurusan') }}" placeholder="Contoh: IPA, IPS, Teknik Informatika">
                    </div>

                    <div style="margin-bottom: 24px;">
                        <label style="display: block; margin-bottom: 8px; color: #333; font-weight: 600;">Password</label>
                        <input type="password" name="password" required 
                               style="width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 8px; font-size: 14px;"
                               placeholder="Minimal 8 karakter">
                    </div>

                    <div style="display: flex; gap: 12px;">
                        <button type="submit" style="flex: 1; padding: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer;">
                            Simpan
                        </button>
                        <button type="button" onclick="closeModal()" style="flex: 1; padding: 12px; background: #e5e7eb; color: #333; border: none; border-radius: 8px; font-size: 15px; font-weight: 600; cursor: pointer;">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openModal() {
                document.getElementById('siswaModal').style.display = 'flex';
            }

            function closeModal() {
                document.getElementById('siswaModal').style.display = 'none';
            }

            // Close modal when clicking outside
            document.getElementById('siswaModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });
        </script>
        @endif

        {{-- Guru section removed from dashboard per request --}}
    </div>
</body>
</html>
