<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Aplikasi ESKUL</title>
    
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
        
        .form-group {
            margin-bottom: 22px;
        }
        
        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 10px;
            margin-bottom: 25px;
        }
        
        .role-option {
            position: relative;
        }
        
        .role-option input[type="radio"] {
            display: none;
        }
        
        .role-label {
            display: block;
            padding: 12px;
            text-align: center;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            cursor: pointer;
            font-size: 12px;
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
        
        .conditional-section {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 22px;
        }
        
        .conditional-section h4 {
            font-size: 12px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .conditional-field {
            display: none;
            animation: slideUp 0.4s ease-out;
        }
        
        .conditional-field.show {
            display: block;
        }
        
        .info-section {
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.05) 0%, rgba(118, 75, 162, 0.05) 100%);
            border: 2px solid rgba(102, 126, 234, 0.2);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 22px;
        }
        
        .info-section h4 {
            font-size: 13px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-text {
            font-size: 13px;
            color: #666;
            margin: 6px 0;
            line-height: 1.5;
        }
        
        .info-text strong {
            color: #333;
            font-weight: 600;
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
        
        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
        
        .register-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .register-link a:hover {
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
            
            .role-selector {
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            
            .role-label {
                padding: 10px;
                font-size: 11px;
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
                <p class="subtitle">Masuk ke Aplikasi Manajemen Ekstrakurikuler</p>
            </div>
            
            @if ($errors->any())
                <div class="alert alert-error">
                    <strong>Login Gagal!</strong>
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
            
            <form action="{{ route('login.store') }}" method="POST">
                @csrf
                
                <!-- Role Selection -->
                <div class="form-group">
                    <label style="display: block; font-weight: 600; margin-bottom: 12px; color: #333;">Anda Login Sebagai</label>
                    <div class="role-selector">
                        <div class="role-option">
                            <input type="radio" id="role_murid" name="login_role" value="murid" {{ old('login_role', 'murid') == 'murid' ? 'checked' : '' }}>
                            <label for="role_murid" class="role-label">👨‍🎓<br>Murid</label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_guru_ekstra" name="login_role" value="guru_ekstrakurikuler" {{ old('login_role') == 'guru_ekstrakurikuler' ? 'checked' : '' }}>
                            <label for="role_guru_ekstra" class="role-label">🎨<br>Guru Ekstra</label>
                        </div>
                        <div class="role-option">
                            <input type="radio" id="role_admin" name="login_role" value="admin" {{ old('login_role') == 'admin' ? 'checked' : '' }}>
                            <label for="role_admin" class="role-label">⚙️<br>Admin</label>
                        </div>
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
                
                <!-- Student Info -->
                <div id="murid-fields" class="conditional-field {{ old('login_role', 'murid') == 'murid' ? 'show' : '' }}">
                    <div class="info-section">
                        <h4>🎓 NIS</h4>
                        <div class="form-group" style="margin-bottom: 0;">
                            <div class="input-wrapper">
                                <span class="input-icon">🆔</span>
                                <input type="text" name="nis" class="form-input" placeholder="Nomor Induk Siswa" value="{{ old('nis') }}">
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Extracurricular Teacher Info (removed NIP requirement) -->
                <div id="guru-ekstra-fields" class="conditional-field {{ old('login_role') == 'guru_ekstrakurikuler' ? 'show' : '' }}"></div>
                
                <!-- Password -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <span class="input-icon">🔐</span>
                        <input type="password" name="password" class="form-input @error('password') is-invalid @enderror" 
                               placeholder="Password" required>
                    </div>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Remember Me -->
                <div class="checkbox-wrapper">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Ingat saya</label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="submit-btn">Masuk</button>
                
                <!-- Register Link -->
                <div class="register-link">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        const roleInputs = document.querySelectorAll('input[name="login_role"]');
        const muridFields = document.getElementById('murid-fields');
        const guruEkstraFields = document.getElementById('guru-ekstra-fields');
        
        function updateFields() {
            const selectedRole = document.querySelector('input[name="login_role"]:checked').value;
            
            // Hide all fields
            muridFields.classList.remove('show');
            guruEkstraFields.classList.remove('show');
            
            // Show selected role fields (guru tidak butuh field tambahan)
            if (selectedRole === 'murid') {
                muridFields.classList.add('show');
            }
        }
        
        roleInputs.forEach(input => {
            input.addEventListener('change', updateFields);
        });
        
        // Initialize on page load
        updateFields();
    </script>
</body>
</html>
