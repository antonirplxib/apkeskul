<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - ESKUL</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>
        body { font-family: 'Inter', sans-serif; background: #f3f4f6; padding: 24px; }
        .container { max-width: 1000px; margin: 0 auto; }
        .card { background: #fff; border-radius: 8px; padding: 18px; box-shadow: 0 6px 18px rgba(0,0,0,0.06); margin-bottom: 18px; }
        <!DOCTYPE html>
        <html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Admin Dashboard - ESKUL</title>
            <link rel="preconnect" href="https://fonts.bunny.net">
            <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
            @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
                @vite(['resources/css/app.css', 'resources/js/app.js'])
            @endif

            <style>
                * { box-sizing: border-box; }
                body { font-family: 'Inter', system-ui, sans-serif; margin:0; background: linear-gradient(135deg,#667eea 0%,#764ba2 100%); min-height:100vh; -webkit-font-smoothing:antialiased; color:#fff }
                .navbar { display:flex; justify-content:space-between; align-items:center; padding:18px 36px; backdrop-filter: blur(6px); background: rgba(255,255,255,0.03); border-bottom:1px solid rgba(255,255,255,0.04); }
                .logo { font-weight:700; font-size:20px; }
                .nav-right { display:flex; gap:12px; align-items:center; }
                .btn-ghost { background:transparent; border:1px solid rgba(255,255,255,0.12); color:#fff; padding:8px 12px; border-radius:8px; text-decoration:none }
                .container { max-width:1100px; margin:34px auto; padding:20px; }
                .panel { background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03)); border-radius:14px; padding:22px; box-shadow: 0 12px 40px rgba(0,0,0,0.25); border:1px solid rgba(255,255,255,0.05); }
                .grid { display:grid; grid-template-columns: 1fr 380px; gap:18px; align-items:start; }
                h1 { margin:0 0 6px; font-size:22px; }
                p.lead { margin:0 0 12px; color:rgba(255,255,255,0.85); }
                .form-row { margin-bottom:12px; }
                label { display:block; font-weight:600; margin-bottom:6px; color:rgba(255,255,255,0.92); }
                input, select, textarea { width:100%; padding:10px 12px; border-radius:10px; border:1px solid rgba(255,255,255,0.06); background: rgba(255,255,255,0.02); color:#fff }
                .btn { padding:10px 14px; background: linear-gradient(135deg,#7c8cff 0%,#9a6bff 100%); color:#fff; border:none; border-radius:10px; cursor:pointer; font-weight:600 }
                .card { background: rgba(255,255,255,0.03); padding:16px; border-radius:12px; border:1px solid rgba(255,255,255,0.04); }
                .muted { color: rgba(255,255,255,0.7); font-size:13px }
                .stat { display:flex; gap:12px; align-items:center; justify-content:space-between }
                .stat .value { font-size:20px; font-weight:700 }
                @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } .container { margin:20px; } .navbar { padding:12px 18px } }
            </style>
        </head>
        <body>
            <div class="navbar">
                <div class="logo">🎭 ESKUL - Admin</div>
                <div class="nav-right">
                    <div class="muted">Selamat datang, {{ auth()->user()->name }}</div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-ghost">Logout</button>
                    </form>
                </div>
            </div>

            <div class="container">
                @if(session('success'))
                    <div style="margin-bottom:16px;">
                        <div class="panel" style="border-left:4px solid rgba(255,255,255,0.12);">{{ session('success') }}</div>
                    </div>
                @endif

                <div class="panel">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
                        <div>
                            <h1>Admin Dashboard</h1>
                            <p class="lead">Kelola kegiatan ekstrakurikuler: tambah jadwal, kelola guru, dan lihat ringkasan aktivitas.</p>
                        </div>
                        <div style="display:flex; gap:10px;">
                            <a href="{{ route('dashboard') }}" class="btn-ghost">Kembali</a>
                            <a href="{{ route('admin.codes.index') }}" class="btn">Kelola Kode</a>
                        </div>
                    </div>

                    <div class="grid">
                        <div>
                            <div class="card" style="margin-bottom:16px;">
                                <h2 style="margin:0 0 8px;">Buat Jadwal Eskul</h2>
                                <form action="{{ route('admin.schedules.store') }}" method="POST">
                                    @csrf
                                    <div class="form-row"><label>Pilih Guru</label>
                                        <select name="teacher_id" required>
                                            <option value="">-- Pilih Guru --</option>
                                            @foreach($teachers as $t)
                                                <option value="{{ $t->id }}">{{ $t->name }} {{ $t->nip ? '(' . $t->nip . ')' : '' }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-row"><label>Nama Kegiatan</label><input type="text" name="activity_name" required></div>
                                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                        <div class="form-row"><label>Tanggal</label><input type="date" name="date" required></div>
                                        <div class="form-row"><label>Lokasi</label><input type="text" name="location"></div>
                                    </div>
                                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
                                        <div class="form-row"><label>Mulai</label><input type="time" name="start_time" required></div>
                                        <div class="form-row"><label>Selesai</label><input type="time" name="end_time" required></div>
                                    </div>
                                    <div class="form-row"><label>Deskripsi</label><textarea name="description" rows="3"></textarea></div>
                                    <div style="text-align:right;">
                                        <button class="btn" type="submit">Buat Jadwal</button>
                                    </div>
                                </form>
                            </div>

                            {{-- Optional: recent schedules list --}}
                            <div class="card">
                                <h2 style="margin:0 0 8px;">Jadwal Terbaru</h2>
                                @if($schedules->isEmpty())
                                    <p class="muted">Belum ada jadwal.</p>
                                @else
                                    <ul style="list-style:none; padding-left:0; margin:0; display:grid; gap:8px;">
                                        @foreach($schedules->take(6) as $s)
                                            <li style="padding:10px; background: rgba(255,255,255,0.02); border-radius:8px; display:flex; justify-content:space-between; align-items:center;">
                                                <div>
                                                    <div style="font-weight:700">{{ $s->activity_name }}</div>
                                                    <div class="muted">{{ is_string($s->date) ? $s->date : ($s->date ? $s->date->format('Y-m-d') : '') }} · {{ $s->start_time }} - {{ $s->end_time }}</div>
                                                </div>
                                                <div class="muted">{{ $s->teacher_name }}</div>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>

                        <aside>
                            <div class="card" style="margin-bottom:12px;">
                                <div class="stat"><div>
                                    <div class="muted">Total Guru</div>
                                    <div class="value">{{ $teachers->count() }}</div>
                                </div></div>
                            </div>

                            <div class="card" style="margin-bottom:12px;">
                                <div class="stat"><div>
                                    <div class="muted">Total Jadwal</div>
                                    <div class="value">{{ $schedules->count() }}</div>
                                </div></div>
                            </div>

                            <div class="card">
                                <h3 style="margin:0 0 8px;">Aksi Cepat</h3>
                                <div style="display:grid; gap:8px;">
                                    @if (Route::has('admin.schedules.create'))
                                        <a href="{{ route('admin.schedules.create') }}" class="btn">Buat Jadwal Baru</a>
                                    @else
                                        <a href="#" class="btn">Buat Jadwal Baru</a>
                                    @endif

                                    @if (Route::has('admin.teachers.index'))
                                        <a href="{{ route('admin.teachers.index') }}" class="btn-ghost">Kelola Guru</a>
                                    @else
                                        <a href="#" class="btn-ghost">Kelola Guru</a>
                                    @endif
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
        </body>
        </html>
