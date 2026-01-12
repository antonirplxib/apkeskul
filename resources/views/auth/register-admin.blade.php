<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Admin - Aplikasi ESKUL</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-family: 'Inter', -apple-system, sans-serif; }
        
        body { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        body::before {
            content: '';
            position: fixed;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
            top: -150px;
            left: -150px;
            animation: float 8s ease-in-out infinite;
            z-index: 1;
        }
        
        body::after {
            content: '';
            position: fixed;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            animation: float 10s ease-in-out infinite reverse;
            z-index: 1;
        }
        
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }
        
        .container {
            width: 100%;
            max-width: 520px;
            padding: 20px;
            position: relative;
            z-index: 10;
            animation: slideUp 0.7s ease-out;
        }
        
        .card {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 50px 45px;
            box-shadow: 0 30px 100px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.4);
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .header {
            text-align: center;
            margin-bottom: 35px;
        }
        
        .logo-box {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.35);
        }
        
        .logo-icon { font-size: 42px; }
        
        .title {
            font-size: 28px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 8px;
        }
        
        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .security-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-top: 10px;
            animation: pulse 2s ease-in-out infinite;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }
        
        .form-group {
            margin-bottom: 22px;
        }
        
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            pointer-events: none;
        }
        
        .input-wrapper .form-input {
            padding-left: 45px;
        }
        
        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .form-input.is-invalid {
            border-color: #e74c3c;
        }
        
        .warning-box {
            background: #fff9e6;
            border: 2px solid #ffd700;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 13px;
            color: #8b6f00;
            line-height: 1.6;
        }
        
        .warning-box strong {
            display: block;
            margin-bottom: 5px;
            color: #ff6b6b;
            font-size: 14px;
        }
        
        .code-input-label {
            font-weight: 600;
            font-size: 13px;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        
        .code-input-group {
            position: relative;
            margin-bottom: 22px;
        }
        
        .form-input.code-input {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            letter-spacing: 2px;
            font-size: 16px;
            padding-left: 45px;
        }
        
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 25px;
            font-size: 13px;
        }
        
        .checkbox-wrapper input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: #667eea;
        }
        
        .checkbox-wrapper label {
            cursor: pointer;
            color: #666;
        }
        
        .checkbox-wrapper a {
            color: #667eea;
            text-decoration: none;
        }
        
        .checkbox-wrapper a:hover {
            text-decoration: underline;
        }
        
        .submit-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 40px rgba(102, 126, 234, 0.4);
        }
        
        .submit-btn:active {
            transform: translateY(0);
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 14px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 13px;
            animation: slideUp 0.4s ease-out;
        }
        
        .alert-error {
            background-color: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }
        
        @media (max-width: 480px) {
            .card {
                padding: 35px 25px;
            }
            
            .logo-box {
                width: 70px;
                height: 70px;
            }
            
            .logo-icon {
                font-size: 35px;
            }
            
            .title {
                font-size: 24px;
            }
            
            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .container {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="logo-box">
                    <div class="logo-icon">⚙️</div>
                </div>
                <h1 class="title">Daftar Admin</h1>
                <p class="subtitle">Aplikasi Manajemen Ekstrakurikuler</p>
                <div class="security-badge">🔒 Halaman Terlindungi</div>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Terjadi kesalahan!</strong>
                    <ul style="margin-top: 8px; margin-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="warning-box">
                <strong>⚠️ Hanya untuk Administrator</strong>
                Halaman ini hanya untuk pendaftaran akun administrator. Anda memerlukan kode rahasia untuk mendaftar sebagai admin.
                <br><br>
                <strong>Cara Mendapatkan Kode:</strong>
                <ul style="margin-left: 20px; margin-top: 8px;">
                    <li>Minta kepada Admin yang sudah ada di sistem</li>
                    <li>Admin dapat membuat kode di menu <strong>/admin/codes</strong></li>
                    <li>Kode bersifat sementara dan akan kadaluarsa</li>
                </ul>
            </div>
            
            <form action="{{ route('register.admin.store') }}" method="POST">
                @csrf
                
                <!-- Basic Info -->
                <div class="form-row">
                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" name="first_name" class="form-input @error('first_name') is-invalid @enderror" 
                                   placeholder="Nama Depan" value="{{ old('first_name') }}" required>
                        </div>
                        @error('first_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" name="last_name" class="form-input @error('last_name') is-invalid @enderror" 
                                   placeholder="Nama Belakang" value="{{ old('last_name') }}" required>
                        </div>
                        @error('last_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                
                <!-- Email -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">✉️</span>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror" 
                               placeholder="Email" value="{{ old('email') }}" required>
                    </div>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Phone -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">📱</span>
                           <input type="tel" name="phone" class="form-input optional @error('phone') is-invalid @enderror" 
                               placeholder="Nomor Telepon (opsional)" value="{{ old('phone') }}">
                    </div>
                    @error('phone')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Admin Secret Code -->
                <div class="code-input-group">
                    <label class="code-input-label">🔐 Kode Rahasia Admin</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔑</span>
                        <input type="password" id="admin_code" name="admin_code" class="form-input code-input @error('admin_code') is-invalid @enderror" 
                               placeholder="Masukkan kode rahasia" required>
                    </div>
                    @error('admin_code')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <p style="font-size: 11px; color: #999; margin-top: 6px;">Kode diberikan oleh admin yang sudah ada di sistem</p>
                </div>
                
                <!-- Password Fields -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">🔐</span>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" 
                               placeholder="Password (min. 8 karakter)" required>
                    </div>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">🔒</span>
                        <input type="password" name="password_confirmation" class="form-input" 
                               placeholder="Konfirmasi Password" required>
                    </div>
                </div>
                
                <!-- Terms Checkbox -->
                <div class="checkbox-wrapper">
                    <input type="checkbox" id="terms" name="terms" required>
                    <label for="terms">
                        Saya setuju dengan <a href="#" onclick="event.preventDefault()">Syarat dan Ketentuan</a>
                    </label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="submit-btn">Daftar Sebagai Admin</button>
                
                <!-- Back Link -->
                <div class="login-link">
                    Bukan Admin? <a href="{{ route('register') }}">Daftar biasa di sini</a> atau <a href="{{ route('login') }}">Masuk</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Toggle password visibility
        const togglePassword = (inputId) => {
            const input = document.getElementById(inputId);
            input.type = input.type === 'password' ? 'text' : 'password';
        };
    </script>
</body>
</html>
