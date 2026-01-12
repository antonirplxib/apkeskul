<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Jadwal - Admin</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>body{font-family:Inter,sans-serif;background:#f3f4f6;padding:24px}.card{background:#fff;padding:18px;border-radius:8px;max-width:800px;margin:0 auto}label{display:block;margin-bottom:6px;font-weight:600}input,select,textarea{width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;margin-bottom:12px}.btn{padding:10px 14px;background:#667eea;color:#fff;border-radius:6px;border:none;cursor:pointer}</style>
</head>
<body>
    <div class="card">
        <h2>Edit Jadwal Eskul</h2>
        <form action="{{ route('admin.schedules.update', $schedule->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label>Pilih Guru</label>
            <select name="teacher_id" required>
                @foreach($teachers as $t)
                    <option value="{{ $t->id }}" {{ $schedule->teacher_id == $t->id ? 'selected' : '' }}>{{ $t->name }} {{ $t->nip ? '(' . $t->nip . ')' : '' }}</option>
                @endforeach
            </select>
            <label>Nama Kegiatan</label>
            <input type="text" name="activity_name" value="{{ old('activity_name', $schedule->activity_name) }}" required>
            <label>Tanggal</label>
            <input type="date" name="date" value="{{ old('date', $schedule->date->format('Y-m-d')) }}" required>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;">
                <div><label>Mulai</label><input type="time" name="start_time" value="{{ old('start_time', $schedule->start_time) }}" required></div>
                <div><label>Selesai</label><input type="time" name="end_time" value="{{ old('end_time', $schedule->end_time) }}" required></div>
            </div>
            <label>Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $schedule->location) }}">
            <label>Deskripsi</label>
            <textarea name="description">{{ old('description', $schedule->description) }}</textarea>
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a href="{{ route('admin.dashboard') }}" style="margin-left:12px;display:inline-block;">Batal</a>
        </form>
    </div>
</body>
</html>
