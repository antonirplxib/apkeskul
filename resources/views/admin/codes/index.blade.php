<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Kode Admin - ESKUL</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { font-family: 'Inter', -apple-system, sans-serif; }
        
        body { 
            background: #f5f7fa;
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .title {
            font-size: 32px;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
        }
        
        .back-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
        
        .card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }
        
        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }
        
        .form-group {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .form-group label {
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        
        .form-input {
            padding: 10px 14px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
            font-size: 12px;
            padding: 8px 12px;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .table-wrapper {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        
        th {
            background: #f9fafb;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e5e7eb;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        tr:hover {
            background: #f9fafb;
        }
        
        .code {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            font-size: 16px;
            letter-spacing: 1px;
            color: #667eea;
            background: #f0f4ff;
            padding: 6px 10px;
            border-radius: 6px;
        }
        
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .badge-warning {
            background: #fff3cd;
            color: #856404;
        }
        
        .badge-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .time-remaining {
            font-size: 12px;
            color: #666;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        
        .empty-state svg {
            width: 80px;
            height: 80px;
            margin-bottom: 20px;
            opacity: 0.5;
        }
        
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .form-group {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-input {
                width: 100%;
            }
            
            .btn {
                width: 100%;
            }
            
            th, td {
                padding: 8px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div style="margin-bottom: 20px;">
            <a href="{{ route('dashboard') }}" class="back-link">← Kembali ke Dashboard</a>
        </div>
        
        <div class="header">
            <h1 class="title">🔑 Kelola Kode Admin</h1>
        </div>
        
        @if (session('success'))
            <div class="alert alert-success">
                <strong>✓ Berhasil!</strong> {!! session('success') !!}
            </div>
        @endif
        
        @if ($errors->any())
            <div class="alert alert-error">
                <strong>✗ Error!</strong>
                <ul style="margin-top: 8px; margin-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <!-- Generate New Code Section -->
        <div class="card">
            <h2 style="margin-bottom: 20px; color: #333;">Generate Kode Admin Baru</h2>
            
            <form action="{{ route('admin.codes.generate') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <div>
                        <label for="expires_in">Kode Berakhir Dalam:</label>
                        <select name="expires_in" id="expires_in" class="form-input" required>
                            <option value="">-- Pilih waktu expiry --</option>
                            <option value="1_hour">1 Jam</option>
                            <option value="6_hours">6 Jam</option>
                            <option value="24_hours">24 Jam (1 Hari)</option>
                            <option value="7_days">7 Hari</option>
                            <option value="30_days">30 Hari</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Generate Kode Baru</button>
                </div>
            </form>
            
            <p style="font-size: 12px; color: #999; margin-top: 15px;">
                💡 Kode akan otomatis dihapus setelah berakhir. Bagikan kode ini kepada calon admin.
            </p>
        </div>
        
        <!-- Codes List Section -->
        <div class="card">
            <h2 style="margin-bottom: 20px; color: #333;">Daftar Kode Admin</h2>
            
            @if ($codes->count() > 0)
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Status</th>
                                <th>Dibuat</th>
                                <th>Berakhir</th>
                                <th>Digunakan Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($codes as $code)
                                <tr>
                                    <td>
                                        <span class="code">{{ $code->code }}</span>
                                    </td>
                                    <td>
                                        @if ($code->used_at)
                                            <span class="badge badge-success">✓ Terpakai</span>
                                        @elseif ($code->expires_at->isPast())
                                            <span class="badge badge-danger">✗ Kadaluarsa</span>
                                        @else
                                            <span class="badge badge-warning">⏱ Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div>{{ $code->created_at->format('d M Y') }}</div>
                                        <div class="time-remaining">{{ $code->created_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        <div>{{ $code->expires_at->format('d M Y') }}</div>
                                        <div class="time-remaining">{{ $code->expires_at->format('H:i') }}</div>
                                    </td>
                                    <td>
                                        @if ($code->used_by)
                                            <span style="font-size: 12px; color: #666;">{{ $code->used_by }}</span>
                                            <div class="time-remaining">{{ $code->used_at->format('d M Y H:i') }}</div>
                                        @else
                                            <span style="color: #999;">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('admin.codes.destroy', $code->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin hapus kode ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 20px;">
                    {{ $codes->links() }}
                </div>
            @else
                <div class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="13" width="18" height="8"></rect>
                        <path d="M7 16h.01"></path>
                        <path d="M12 16h.01"></path>
                        <path d="M17 16h.01"></path>
                        <path d="M7 20h.01"></path>
                        <path d="M12 20h.01"></path>
                        <path d="M17 20h.01"></path>
                        <path d="M9 13V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v4"></path>
                    </svg>
                    <h3>Belum Ada Kode</h3>
                    <p>Buat kode admin baru menggunakan form di atas.</p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
