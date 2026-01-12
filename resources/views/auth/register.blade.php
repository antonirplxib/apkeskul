<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - Aplikasi ESKUL</title>
    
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
        
        .container {
            width: 100%;
            max-width: 600px;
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
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 22px;
        }
        
        .form-group {
            margin-bottom: 22px;
        }
        
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 25px;
            max-width: 400px;
        }
        
        .role-option {
            position: relative;
        }
        
        .role-option input[type="radio"] {
            display: none;
        }
        
        .role-label {
            display: block;
            padding: 15px;
            text-align: center;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #666;
            transition: all 0.3s ease;
        }
        
        .role-option input[type="radio"]:checked + .role-label {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-color: #667eea;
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
        
        .conditional-field {
            display: none;
            animation: slideUp 0.4s ease-out;
        }
        
        .conditional-field.show {
            display: block;
        }
        
        .error-message {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .form-input.is-invalid {
            border-color: #e74c3c;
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
        
        .alert-success {
            background-color: #efe;
            color: #3c3;
            border: 1px solid #cfc;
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
            
            .role-selector {
                grid-template-columns: 1fr;
                gap: 10px;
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
                    <div class="logo-icon">📚</div>
                </div>
                <h1 class="title">ESKUL</h1>
                <p class="subtitle">Daftar Aplikasi Manajemen Ekstrakurikuler</p>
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
            
            <form action="{{ route('register.store') }}" method="POST">
                @csrf
                
                <!-- Role Selection (Guru Ekstrakurikuler atau Admin) -->
                <div class="form-group">
                    <label style="display: block; font-weight: 600; margin-bottom: 12px; color: #333;">Pilih Tipe Pengguna</label>
                    <div class="role-selector">
                        <div class="role-option">
                            <input type="radio" id="role_guru_ekstra" name="role" value="guru_ekstrakurikuler" {{ old('role', 'guru_ekstrakurikuler') == 'guru_ekstrakurikuler' ? 'checked' : '' }} required>
                            <label for="role_guru_ekstra" class="role-label">🎨 Guru Ekstra</label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_admin" name="role" value="admin" {{ old('role') == 'admin' ? 'checked' : '' }}>
                            <label for="role_admin" class="role-label">⚙️ Admin</label>
                        </div>
                    </div>
                    <p style="margin-top: 8px; color: #666; font-size: 13px;">
                        Murid tidak dapat mendaftar melalui halaman ini.
                    </p>
                    @error('role')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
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
                
                <!-- Extracurricular Teacher Fields (none required currently) -->
                <div id="guru-ekstra-fields" class="conditional-field {{ old('role', 'guru_ekstrakurikuler') == 'guru_ekstrakurikuler' ? 'show' : '' }}"></div>
                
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
                <button type="submit" class="submit-btn">Daftar Sekarang</button>
                
                <!-- Login Link -->
                <div class="login-link">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </div>
                
                <p style="text-align: center; font-size: 12px; color: #999; margin-top: 15px;">
                    Ingin mendaftar sebagai <strong>Admin</strong>? <a href="{{ route('register.admin') }}" style="color: #667eea; text-decoration: none; font-weight: 600;">Klik di sini</a>
                </p>
            </form>
        </div>
    </div>
    
    <script>
        const roleInputs = document.querySelectorAll('input[name="role"]');
        const guruFields = document.getElementById('guru-ekstra-fields');
        function updateFields() {
            // Tidak ada field tambahan yang wajib saat ini
            guruFields.classList.remove('show');
        }

        roleInputs.forEach(input => input.addEventListener('change', updateFields));
        updateFields();
    </script>
</body>
</html>
