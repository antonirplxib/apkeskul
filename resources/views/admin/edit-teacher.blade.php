<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Guru - Admin</title>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <style>body{font-family:Inter,sans-serif;background:#f3f4f6;padding:24px}.card{background:#fff;padding:18px;border-radius:8px;max-width:720px;margin:0 auto}label{display:block;margin-bottom:6px;font-weight:600}input,select{width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px;margin-bottom:12px}.btn{padding:10px 14px;background:#667eea;color:#fff;border-radius:6px;border:none;cursor:pointer}</style>
</head>
<body>
    <div class="card">
        <h2>Edit Guru</h2>
        <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
            @csrf
            @method('PUT')
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name', $teacher->name) }}" required>
            <label>NIP</label>
            <input type="text" name="nip" value="{{ old('nip', $teacher->nip) }}">
            <label>Eskul</label>
            <input type="text" name="activity_name" value="{{ old('activity_name', $teacher->activity_name) }}">
            <button class="btn" type="submit">Simpan Perubahan</button>
            <a href="{{ route('admin.dashboard') }}" style="margin-left:12px;display:inline-block;">Batal</a>
        </form>
    </div>
</body>
</html>
