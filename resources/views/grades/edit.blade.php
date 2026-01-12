@extends('layouts.app')

@section('title', 'Edit Penilaian')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > 
        <a href="{{ route('grades.index') }}">Penilaian ESKUL</a> > Edit
    </div>

    <div class="page-header">
        <div>
            <h1>✏️ Edit Penilaian</h1>
            <p>Ubah data penilaian siswa</p>
        </div>
        <a href="{{ route('grades.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-card">
        <form action="{{ route('grades.update', $grade->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px;">
                <!-- Nama Siswa (Read Only) -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Nama Siswa</label>
                    <input type="text" value="{{ $grade->user->name }}" disabled style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.6); font-family: inherit;">
                </div>

                <!-- Activity Name -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Nama Kegiatan <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="activity_name" value="{{ old('activity_name', $grade->activity_name) }}" required style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                    @error('activity_name')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Nilai -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Nilai (0-100) <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="value" value="{{ old('value', $grade->value) }}" required min="0" max="100" step="0.1" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                    @error('value')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Catatan -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Catatan / Feedback</label>
                    <input type="text" name="notes" value="{{ old('notes', $grade->notes) }}" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                    @error('notes')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Info Tanggal Penilaian -->
            <div style="background: rgba(99, 102, 241, 0.1); border-left: 3px solid #6366f1; padding: 16px; border-radius: 6px; margin-bottom: 28px;">
                <h3 style="color: #6366f1; margin-bottom: 8px; font-size: 14px;"><i class="fas fa-info-circle"></i> Informasi Penilaian</h3>
                <div style="color: rgba(255,255,255,0.8); font-size: 13px; line-height: 1.8;">
                    <p><strong>Dinilai Oleh:</strong> {{ $grade->gradedBy->name ?? 'Sistem' }}</p>
                    <p><strong>Tanggal Penilaian:</strong> {{ $grade->graded_at ? $grade->graded_at->format('d M Y H:i') : 'Belum ditentukan' }}</p>
                    <p><strong>Terakhir Diubah:</strong> {{ $grade->updated_at->format('d M Y H:i') }}</p>
                </div>
            </div>

            <!-- Tombol Action -->
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="{{ route('grades.index') }}" class="btn-back"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>

    <!-- Tombol Kembali ke Dashboard -->
    <div style="margin-top: 28px; text-align: center;">
        <a href="{{ route('dashboard') }}" class="btn-back" style="display: inline-block; font-size: 15px; padding: 12px 24px;"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
@endsection
