<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Aplikasi Eskul</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-family: 'Inter', system-ui, sans-serif; }
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: #222;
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
            sticky: top 0;
            z-index: 100;
        }
        
        .logo { font-size: 24px; font-weight: 700; color: #fff; cursor: pointer; }
        .nav-right { display: flex; gap: 18px; align-items: center; }
        .user-name { color: rgba(255,255,255,0.9); font-size: 14px; }
        .btn-logout { padding: 8px 14px; background: rgba(255,255,255,0.12); color: #fff; border: 1px solid rgba(255,255,255,0.08); border-radius: 8px; cursor: pointer; }
        .btn-logout:hover { background: rgba(255,255,255,0.18); }
        
        .container { max-width: 1200px; margin: 40px auto; padding: 24px; }
        
        .page-header {
            background: linear-gradient(135deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
            border-radius: 16px;
            padding: 36px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.18);
            border: 1px solid rgba(255,255,255,0.05);
            color: #fff;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .page-header h1 { font-size: 32px; margin-bottom: 8px; }
        .page-header p { color: rgba(255,255,255,0.8); font-size: 14px; }
        
        .btn-back {
            padding: 10px 16px;
            background: rgba(255,255,255,0.12);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-back:hover { background: rgba(255,255,255,0.18); }
        
        .content-card {
            background: rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.18);
            border: 1px solid rgba(255,255,255,0.04);
            color: #fff;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }
        
        .empty-icon { font-size: 64px; margin-bottom: 20px; }
        .empty-state h2 { font-size: 24px; margin-bottom: 10px; }
        .empty-state p { color: rgba(255,255,255,0.7); font-size: 16px; margin-bottom: 30px; }
        
        .btn-primary {
            padding: 12px 24px;
            background: linear-gradient(135deg, #7c8cff 0%, #9a6bff 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }
        
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3); }

        /* Optional fields: black background for better contrast */
        input.optional, select.optional, textarea.optional {
            background: #000 !important;
            color: #fff !important;
            border: 1px solid rgba(255,255,255,0.12) !important;
        }
        
        .breadcrumb {
            color: rgba(255,255,255,0.6);
            font-size: 13px;
            margin-bottom: 20px;
        }
        
        .breadcrumb a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        
        .breadcrumb a:hover { text-decoration: underline; }
        
        @media (max-width: 640px) {
            .navbar { padding: 14px; }
            .container { padding: 16px; margin: 20px auto; }
            .page-header { padding: 24px; flex-direction: column; text-align: center; gap: 15px; }
            .page-header h1 { font-size: 24px; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="{{ route('dashboard') }}" class="logo">🎭 ESKUL</a>
        <div class="nav-right">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        @if ($errors->any())
            <div style="background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444; color: #fca5a5; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div style="background: rgba(34, 197, 94, 0.2); border: 1px solid #22c55e; color: #86efac; padding: 16px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
