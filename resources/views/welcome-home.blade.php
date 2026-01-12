<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi ESKUL - Kelola Kegiatan Ekstrakurikuler Sekolah</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-family: 'Inter', system-ui, sans-serif; scroll-behavior: smooth; }
        body { background: #f8f9fa; color: #333; line-height: 1.6; }
        
        /* Navbar Styles */
        .navbar { 
            background: white; 
            backdrop-filter: blur(10px); 
            padding: 15px 40px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 15px rgba(0,0,0,0.08); 
            position: sticky; 
            top: 0; 
            z-index: 100; 
        }
        .navbar-brand { 
            font-size: 26px; 
            font-weight: 700; 
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); 
            background-clip: text; 
            -webkit-background-clip: text; 
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .navbar-brand i { 
            -webkit-text-fill-color: #6366f1;
            font-size: 28px;
        }
        .navbar-nav { display: flex; gap: 20px; align-items: center; }
        .btn-nav { 
            padding: 10px 20px; 
            border: none; 
            border-radius: 8px; 
            font-weight: 500; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            text-decoration: none; 
            display: inline-block;
            font-size: 14px;
        }
        .btn-login-nav { 
            background: transparent; 
            color: #6366f1; 
            border: 2px solid #6366f1; 
        }
        .btn-login-nav:hover { 
            background: #6366f1; 
            color: white;
            transform: translateY(-2px);
        }
        .btn-register-nav { 
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); 
            color: white;
            border: 2px solid transparent;
        }
        .btn-register-nav:hover { 
            transform: translateY(-2px); 
            box-shadow: 0 10px 30px rgba(99, 102, 241, 0.3); 
        }
        
        /* Hero Section */
        .hero { 
            min-height: calc(100vh - 70px); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 60px 20px; 
            background: linear-gradient(135deg, #f8f9fa 0%, #f0f4ff 100%);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            animation: float 6s ease-in-out infinite;
        }
        .hero::after {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -50px;
            left: -50px;
            animation: float 8s ease-in-out infinite reverse;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(20px); }
        }
        .hero-content { 
            max-width: 1100px; 
            margin: 0 auto; 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 80px; 
            align-items: center;
            position: relative;
            z-index: 2;
        }
        @media (max-width: 768px) {
            .hero-content { grid-template-columns: 1fr; gap: 40px; }
            .hero { padding: 40px 20px; }
        }
        
        .hero-text h1 { 
            font-size: 52px; 
            font-weight: 800; 
            color: #1a202c; 
            margin-bottom: 20px; 
            line-height: 1.2;
            letter-spacing: -0.5px;
        }
        .hero-text p { 
            font-size: 18px; 
            color: #64748b; 
            margin-bottom: 35px; 
            line-height: 1.8;
        }
        .hero-buttons { 
            display: flex; 
            gap: 15px; 
            flex-wrap: wrap;
            align-items: center;
        }
        .btn-primary { 
            padding: 14px 35px; 
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); 
            color: white; 
            border: none; 
            border-radius: 8px; 
            font-weight: 600; 
            font-size: 15px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            text-decoration: none; 
            display: inline-block;
            box-shadow: 0 5px 20px rgba(99, 102, 241, 0.3);
        }
        .btn-primary:hover { 
            transform: translateY(-3px); 
            box-shadow: 0 15px 40px rgba(99, 102, 241, 0.4);
        }
        .btn-secondary { 
            padding: 14px 35px; 
            background: white; 
            color: #6366f1; 
            border: 2px solid #6366f1; 
            border-radius: 8px; 
            font-weight: 600; 
            font-size: 15px; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            text-decoration: none; 
            display: inline-block;
        }
        .btn-secondary:hover { 
            background: #f0f4ff;
            transform: translateY(-3px);
        }
        
        .hero-image { 
            text-align: center;
            position: relative;
        }
        .hero-image-box { 
            background: white;
            backdrop-filter: blur(10px); 
            border-radius: 20px; 
            padding: 50px; 
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        .hero-image-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(99, 102, 241, 0.15);
        }
        .icon-large { 
            font-size: 100px; 
            margin-bottom: 20px;
            display: inline-block;
        }
        .hero-image p { 
            color: #64748b; 
            font-size: 16px;
            font-weight: 500;
        }
        
        /* Features Section */
        .features { 
            background: white; 
            padding: 100px 40px;
            position: relative;
        }
        .features-container { max-width: 1200px; margin: 0 auto; }
        .section-header {
            text-align: center;
            margin-bottom: 70px;
        }
        .section-label {
            color: #6366f1;
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }
        .features-title { 
            font-size: 42px; 
            font-weight: 800; 
            color: #1a202c;
            margin-bottom: 15px;
        }
        .features-subtitle {
            font-size: 18px;
            color: #64748b;
            max-width: 600px;
            margin: 0 auto;
        }
        .features-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); 
            gap: 30px;
        }
        .feature-card { 
            background: #f8f9fa;
            padding: 40px 30px; 
            border-radius: 12px; 
            text-align: center; 
            transition: all 0.3s ease;
            border: 1px solid #e2e8f0;
            position: relative;
            overflow: hidden;
        }
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #6366f1 0%, #8b5cf6 100%);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }
        .feature-card:hover { 
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
            background: white;
        }
        .feature-card:hover::before {
            transform: scaleX(1);
        }
        .feature-icon { 
            font-size: 48px; 
            margin-bottom: 20px;
            display: inline-block;
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-style: normal;
        }
        .feature-card h3 { 
            font-size: 20px; 
            font-weight: 700; 
            margin-bottom: 12px; 
            color: #1a202c;
        }
        .feature-card p { 
            color: #64748b; 
            font-size: 14px; 
            line-height: 1.7;
        }
        
        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: white;
            padding: 80px 40px;
            text-align: center;
            margin: 50px 40px;
            border-radius: 16px;
        }
        .cta-title {
            font-size: 40px;
            font-weight: 800;
            margin-bottom: 15px;
        }
        .cta-text {
            font-size: 18px;
            opacity: 0.95;
            margin-bottom: 30px;
        }
        
        /* Footer */
        .footer { 
            background: #1e293b; 
            color: #cbd5e1;
            text-align: center; 
            padding: 40px;
            font-size: 14px;
            border-top: 1px solid #334155;
        }
        .footer p {
            margin: 0;
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar { padding: 15px 20px; }
            .hero-text h1 { font-size: 36px; }
            .hero-text p { font-size: 16px; }
            .features { padding: 60px 20px; }
            .features-title { font-size: 32px; }
            .cta-section { margin: 30px 20px; padding: 50px 20px; }
            .cta-title { font-size: 28px; }
            .btn-nav { padding: 8px 16px; font-size: 12px; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-theater-masks"></i> ESKUL
        </div>
        <div class="navbar-nav">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-nav btn-register-nav">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-nav btn-login-nav">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-nav btn-register-nav">Daftar</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Kelola Ekstrakurikuler Sekolah dengan Mudah</h1>
                <p>Platform digital yang memudahkan sekolah dalam mengelola berbagai kegiatan ekstrakurikuler, dari pendaftaran peserta hingga monitoring kehadiran dan pelaporan secara terintegrasi.</p>
                <div class="hero-buttons">
                    <a href="{{ route('register') }}" class="btn-primary">
                        <i class="fas fa-rocket"></i> Mulai Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn-secondary">
                        <i class="fas fa-sign-in-alt"></i> Masuk
                    </a>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-image-box">
                    <div class="icon-large">🎯</div>
                    <p>Kelola semua kegiatan ekstrakurikuler di satu tempat</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="features-container">
            <div class="section-header">
                <div class="section-label">Fitur Unggulan</div>
                <h2 class="features-title">Solusi Lengkap untuk Manajemen ESKUL</h2>
                <p class="features-subtitle">Semua yang Anda butuhkan untuk mengelola kegiatan ekstrakurikuler dengan efisien dan profesional</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📋</div>
                    <h3>Daftar Kegiatan</h3>
                    <p>Lihat dan kelola semua daftar kegiatan ekstrakurikuler yang tersedia di sekolah dengan mudah dan terstruktur.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">👥</div>
                    <h3>Manajemen Peserta</h3>
                    <p>Kelola daftar peserta, tracking kehadiran, dan monitoring perkembangan setiap peserta secara real-time.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">✅</div>
                    <h3>Absensi Siswa</h3>
                    <p>Merekam kehadiran siswa pada setiap kegiatan ekstrakurikuler dengan sistem yang terintegrasi.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Laporan & Statistik</h3>
                    <p>Dapatkan laporan lengkap dengan visualisasi data dan statistik partisipasi peserta yang komprehensif.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔐</div>
                    <h3>Keamanan Data</h3>
                    <p>Data peserta dan kegiatan terlindungi dengan enkripsi tingkat tinggi dan backup otomatis setiap hari.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3>Akses Mobile</h3>
                    <p>Akses aplikasi dari perangkat manapun dengan responsive design yang sempurna dan intuitif.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-title">Siap untuk Memulai?</div>
        <p class="cta-text">Daftarkan sekolah Anda sekarang dan nikmati free trial selama 30 hari</p>
        <a href="{{ route('register') }}" class="btn-primary">Buat Akun Sekarang</a>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2025 Aplikasi ESKUL. Semua hak cipta dilindungi. | Kelola kegiatan ekstrakurikuler sekolah dengan mudah dan efisien.</p>
    </footer>
</body>
</html>
