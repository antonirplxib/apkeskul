@extends('layouts.app')

@section('title', 'Tambah Penilaian')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > 
        <a href="{{ route('grades.index') }}">Penilaian ESKUL</a> > Tambah
    </div>

    <div class="page-header">
        <div>
            <h1>➕ Tambah Penilaian Baru</h1>
            <p>Buat penilaian baru untuk siswa</p>
        </div>
        <a href="{{ route('grades.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-card">
        <form action="{{ route('grades.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 28px;">
                <!-- User Selection -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Pilih Siswa <span style="color: #ef4444;">*</span></label>
                    <select name="user_id" required style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit; appearance: none; background-image: url('data:image/svg+xml;utf8,<svg fill=\"white\" height=\"24\" viewBox=\"0 0 24 24\" width=\"24\" xmlns=\"http://www.w3.org/2000/svg\"><path d=\"M7 10l5 5 5-5z\"/></svg>'); background-repeat: no-repeat; background-position: right 8px center; padding-right: 40px;">
                        <option value="" style="background: #1a1a1a; color: #fff;">-- Pilih Siswa --</option>
                        @foreach(\App\Models\User::where('role', '!=', 'admin')->orderBy('name')->get() as $student)
                            <option value="{{ $student->id }}" style="background: #1a1a1a; color: #fff;">
                                {{ $student->name }} ({{ $student->role }})
                            </option>
                        @endforeach
                    </select>
                    @error('user_id')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Activity Name -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Nama Kegiatan <span style="color: #ef4444;">*</span></label>
                    <input type="text" name="activity_name" value="{{ old('activity_name') }}" required placeholder="Contoh: Basket, Voli, Pramuka" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                    @error('activity_name')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Nilai -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Nilai (0-100) <span style="color: #ef4444;">*</span></label>
                    <input type="number" name="value" value="{{ old('value') }}" required min="0" max="100" step="0.1" placeholder="Contoh: 85.5" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                    @error('value')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                    <div style="font-size: 12px; color: rgba(255,255,255,0.6); margin-top: 6px;">
                        Skala: 85-100 (Sangat Baik) | 75-84 (Baik) | 65-74 (Cukup) | <65 (Kurang)
                    </div>
                </div>

                <!-- Catatan -->
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Catatan / Feedback</label>
                    <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Opsional: Catatan untuk siswa" class="optional" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; font-family: inherit;">
                    @error('notes')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Informasi Bantuan -->
            <div style="background: rgba(99, 102, 241, 0.1); border-left: 3px solid #6366f1; padding: 16px; border-radius: 6px; margin-bottom: 28px;">
                <h3 style="color: #6366f1; margin-bottom: 8px; font-size: 14px;"><i class="fas fa-info-circle"></i> Panduan Penilaian</h3>
                <ul style="color: rgba(255,255,255,0.8); font-size: 13px; margin-left: 20px; line-height: 1.8;">
                    <li><strong>85-100:</strong> Sangat Baik (Peserta sangat menguasai materi dan aktif berkontribusi)</li>
                    <li><strong>75-84:</strong> Baik (Peserta menguasai materi dengan baik)</li>
                    <li><strong>65-74:</strong> Cukup (Peserta cukup menguasai materi namun perlu perbaikan)</li>
                    <li><strong>< 65:</strong> Kurang (Peserta perlu lebih banyak latihan dan perbaikan)</li>
                </ul>
            </div>

            <!-- Tombol Action -->
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Penilaian</button>
                <a href="{{ route('grades.index') }}" class="btn-back"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>

    <!-- Tombol Kembali ke Dashboard -->
    <div style="margin-top: 28px; text-align: center;">
        <a href="{{ route('dashboard') }}" class="btn-back" style="display: inline-block; font-size: 15px; padding: 12px 24px;"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
@endsection
