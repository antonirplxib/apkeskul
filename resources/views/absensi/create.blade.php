@extends('layouts.app')

@section('title', 'Input Absensi')

@section('content')
<div class="page-header">
    <div>
        <h1>Input Absensi</h1>
        <p>Catat kehadiran siswa</p>
    </div>
    <a href="{{ route('absensi.index') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <form method="POST" action="{{ route('absensi.store') }}">
        @csrf
            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Siswa</label>
                <input type="text" name="siswa" required placeholder="Masukkan nama siswa" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; border-radius: 8px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Eskul/Kegiatan</label>
                <select name="activity_id" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; border-radius: 8px;">
                    <option value="">Pilih Eskul/Kegiatan (Opsional)</option>
                    @if($activities->isNotEmpty())
                        @foreach($activities as $activity)
                            <option value="{{ $activity->id }}">{{ $activity->name }}</option>
                        @endforeach
                    @else
                        <option value="" disabled>Belum ada eskul/kegiatan terdaftar</option>
                    @endif
                </select>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Tanggal</label>
                <input type="date" name="tanggal" required value="{{ today()->format('Y-m-d') }}" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; border-radius: 8px;">
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Status Kehadiran</label>
                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px;">
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="hadir" required style="margin-right: 8px;">
                        <span>✅ Hadir</span>
                    </label>
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="izin" required style="margin-right: 8px;">
                        <span>📝 Izin</span>
                    </label>
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="sakit" required style="margin-right: 8px;">
                        <span>🏥 Sakit</span>
                    </label>
                    <label style="display: flex; align-items: center; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.05); border-radius: 8px; cursor: pointer;">
                        <input type="radio" name="status" value="alpa" required style="margin-right: 8px;">
                        <span>❌ Alpa</span>
                    </label>
                </div>
            </div>

            <div>
                <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.9);">Keterangan</label>
                <textarea name="keterangan" rows="3" placeholder="Tambahkan keterangan (opsional)" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; border-radius: 8px; resize: vertical;"></textarea>
            </div>

            <div style="display: flex; gap: 12px;">
                <button type="submit" class="btn-primary">Simpan Absensi</button>
                <a href="{{ route('absensi.index') }}" class="btn-back">Batal</a>
            </div>
        </div>
    </form>
</div>
@endsection
