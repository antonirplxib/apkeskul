<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guru - Admin ESKUL</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <style>
        * { box-sizing: border-box; }
        body { font-family: 'Inter', system-ui, sans-serif; margin:0; background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); min-height:100vh; color:#fff }
        .navbar { display:flex; justify-content:space-between; align-items:center; padding:18px 36px; backdrop-filter: blur(6px); background: rgba(255,255,255,0.03); border-bottom:1px solid rgba(255,255,255,0.04); }
        .logo { font-weight:700; font-size:20px; }
        .nav-right { display:flex; gap:12px; align-items:center; }
        .btn-ghost { background:transparent; border:1px solid rgba(255,255,255,0.12); color:#fff; padding:8px 12px; border-radius:8px; text-decoration:none }
        .container { max-width:1100px; margin:34px auto; padding:20px; }
        .panel { background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03)); border-radius:14px; padding:22px; box-shadow: 0 12px 40px rgba(0,0,0,0.25); border:1px solid rgba(255,255,255,0.05); }
        table { width:100%; border-collapse:collapse; background: rgba(255,255,255,0.02); border-radius:10px; overflow:hidden }
        th, td { padding:12px 10px; text-align:left; border-bottom:1px solid rgba(255,255,255,0.04); }
        th { font-weight:700; color:rgba(255,255,255,0.9) }
        .muted { color: rgba(255,255,255,0.75); }
        .btn { padding:8px 12px; background: linear-gradient(135deg,#7c8cff 0%,#9a6bff 100%); color:#fff; border:none; border-radius:8px; cursor:pointer }
        .action-delete { background:#ef4444; padding:6px 10px; color:#fff; border-radius:6px; text-decoration:none }
        .action-edit { background:#f59e0b; padding:6px 10px; color:#fff; border-radius:6px; text-decoration:none }
        @media (max-width:900px){ .container{margin:20px} }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="logo">🎭 ESKUL</div>
        <div class="nav-right">
            <a href="{{ route('dashboard') }}" class="btn-ghost">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-ghost">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="panel">
            <h1 style="margin:0 0 8px;">Daftar Guru Ekstrakurikuler</h1>
            <p class="muted">Kelola data guru: tambah, edit, atau hapus.</p>

            <div style="margin-top:16px; margin-bottom:12px; display:flex; justify-content:flex-end; gap:8px;">
                <a href="{{ route('admin.dashboard') }}" class="btn-ghost">Kembali</a>
                <a href="#tambah-guru" class="btn">Tambah Guru</a>
            </div>

            <div id="tambah-guru" style="margin-bottom:18px;">
                @if(Route::has('admin.teachers.store'))
                <form action="{{ route('admin.teachers.store') }}" method="POST" class="card">
                    @csrf
                    @if($errors->any())
                        <div style="background:rgba(239,68,68,0.06); padding:10px; border-radius:8px; margin-bottom:10px; border:1px solid rgba(239,68,68,0.12); color:#fff;">
                            <strong>Terjadi error:</strong>
                            <ul style="margin:6px 0 0 16px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div>
                            <label>Nama <span style="color:#ffd;">*</span></label>
                            <input type="text" name="name" required placeholder="Contoh: Budi Santoso" value="{{ old('name') }}">
                            @error('name') <div class="muted" style="color:#ffdddd">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label>NIP</label>
                            <input type="text" name="nip" placeholder="Nomor Induk Pegawai" value="{{ old('nip') }}">
                            @error('nip') <div class="muted" style="color:#ffdddd">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:12px;">
                        <div>
                            <label>Email</label>
                            <input type="email" name="email" placeholder="guru@sekolah.sch.id" value="{{ old('email') }}">
                            @error('email') <div class="muted" style="color:#ffdddd">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label>Phone</label>
                            <input type="text" name="phone" placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                            @error('phone') <div class="muted" style="color:#ffdddd">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div style="margin-top:12px; display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <div>
                            <label>Eskul (activity)</label>
                            <input type="text" name="activity_name" placeholder="Pramuka / Seni Tari" value="{{ old('activity_name') }}">
                            @error('activity_name') <div class="muted" style="color:#ffdddd">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label>Alamat</label>
                            <input type="text" name="address" placeholder="Kecamatan / Kota" value="{{ old('address') }}">
                            @error('address') <div class="muted" style="color:#ffdddd">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div style="display:flex; justify-content:space-between; align-items:center; margin-top:14px;">
                        <div class="muted">Fields bertanda * wajib diisi</div>
                        <div>
                            <button type="reset" class="btn-ghost" style="margin-right:8px;">Reset</button>
                            <button class="btn" type="submit">Tambah Guru</button>
                        </div>
                    </div>
                </form>
                @endif
            </div>

            @if($teachers->isEmpty())
                <div class="card" style="padding:14px; border-radius:8px; background:rgba(255,255,255,0.02);">
                    <p class="muted">Belum ada guru terdaftar.</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Eskul</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $t)
                        <tr>
                            <td>{{ $t->name }}</td>
                            <td class="muted">{{ $t->nip }}</td>
                            <td class="muted">{{ $t->activity_name }}</td>
                            <td>
                                @if(Route::has('admin.teachers.edit'))
                                    <a href="{{ route('admin.teachers.edit', $t->id) }}" class="action-edit">Edit</a>
                                @endif
                                @if(Route::has('admin.teachers.destroy'))
                                    <form action="{{ route('admin.teachers.destroy', $t->id) }}" method="POST" style="display:inline; margin-left:8px;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-delete" onclick="return confirm('Hapus guru ini?')">Hapus</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</body>
</html>