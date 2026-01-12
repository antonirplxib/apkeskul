@extends('layouts.app')

@section('title', 'Edit Absensi')

@section('content')
<div class="page-header">
    <div>
        <h1>Edit Absensi</h1>
        <p>Perbarui data absensi</p>
    </div>
    <a href="{{ route('absensi.index') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('absensi.update', $absensi) }}">
        @csrf
        @method('PUT')
        <div style="display: grid; gap: 20px; max-width: 600px;">
            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Siswa</label>
                <input type="text" value="{{ $absensi->user->name }}" readonly style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.7); border-radius: 8px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Tanggal</label>
                <input type="text" value="{{ $absensi->tanggal->format('d/m/Y') }}" readonly style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.7); border-radius: 8px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Status Kehadiran</label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: {{ $absensi->status == 'hadir' ? 'rgba(34, 197, 94, 0.2)' : 'rgba(255,255,255,0.05)' }}; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="hadir" {{ $absensi->status == 'hadir' ? 'checked' : '' }} required style="margin-right: 8px;">
                        <span>✅ Hadir</span>
                    </label>
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: {{ $absensi->status == 'izin' ? 'rgba(251, 191, 36, 0.2)' : 'rgba(255,255,255,0.05)' }}; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="izin" {{ $absensi->status == 'izin' ? 'checked' : '' }} required style="margin-right: 8px;">
                        <span>📝 Izin</span>
                    </label>
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: {{ $absensi->status == 'sakit' ? 'rgba(59, 130, 246, 0.2)' : 'rgba(255,255,255,0.05)' }}; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="sakit" {{ $absensi->status == 'sakit' ? 'checked' : '' }} required style="margin-right: 8px;">
                        <span>🏥 Sakit</span>
                    </label>
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: {{ $absensi->status == 'alpa' ? 'rgba(239, 68, 68, 0.2)' : 'rgba(255,255,255,0.05)' }}; border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="alpa" {{ $absensi->status == 'alpa' ? 'checked' : '' }} required style="margin-right: 8px;">
                        <span>❌ Alpa</span>
                    </label>
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Tambahkan keterangan (opsional)" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; border-radius: 8px; resize: vertical;">{{ $absensi->keterangan }}</textarea>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">Update Absensi</button>
                <a href="{{ route('absensi.index') }}" class="btn-back">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection
