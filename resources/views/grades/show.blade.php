@extends('layouts.app')

@section('title', 'Detail Penilaian')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > 
        <a href="{{ route('grades.index') }}">Penilaian ESKUL</a> > Detail
    </div>

    @php
        $category = '';
        $categoryColor = '';
        $categoryEmoji = '';
        if ($grade->value >= 85) {
            $category = 'Sangat Baik';
            $categoryColor = '#10b981';
            $categoryEmoji = '😊';
        } elseif ($grade->value >= 75) {
            $category = 'Baik';
            $categoryColor = '#3b82f6';
            $categoryEmoji = '👍';
        } elseif ($grade->value >= 65) {
            $category = 'Cukup';
            $categoryColor = '#f59e0b';
            $categoryEmoji = '🤔';
        } else {
            $category = 'Kurang';
            $categoryColor = '#ef4444';
            $categoryEmoji = '⚠️';
        }
    @endphp

    <div class="page-header">
        <div>
            <h1>📊 Detail Penilaian</h1>
            <p>Informasi lengkap tentang penilaian Anda</p>
        </div>
        <a href="{{ route('grades.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-card">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 28px;">
            <!-- Main Info -->
            <div style="grid-column: span 2;">
                <h2 style="margin-bottom: 20px; color: rgba(255,255,255,0.9); font-size: 24px;">{{ $grade->activity_name }}</h2>
                
                <div style="background: rgba(255,255,255,0.03); padding: 24px; border-radius: 12px; border: 1px solid rgba(255,255,255,0.1); margin-bottom: 20px;">
                    <div style="text-align: center;">
                        <div style="font-size: 64px; margin-bottom: 16px;">
                            <span style="background: linear-gradient(135deg, #7c8cff 0%, #9a6bff 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; font-weight: 700;">
                                {{ $grade->value }}
                            </span>
                        </div>
                        <div style="font-size: 20px; margin-bottom: 12px;">{{ $categoryEmoji }}</div>
                        <span style="background: {{ $categoryColor }}30; color: {{ $categoryColor }}; padding: 10px 20px; border-radius: 20px; display: inline-block; border-left: 3px solid {{ $categoryColor }}; font-weight: 600; font-size: 16px;">
                            {{ $category }}
                        </span>
                    </div>
                </div>

                <!-- Details -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                    <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border-left: 3px solid #7c8cff;">
                        <div style="color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 8px;">Tanggal Penilaian</div>
                        <div style="color: rgba(255,255,255,0.9); font-weight: 600;">
                            {{ $grade->graded_at ? $grade->graded_at->format('d M Y H:i') : 'Belum ditentukan' }}
                        </div>
                    </div>

                    <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border-left: 3px solid #9a6bff;">
                        <div style="color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 8px;">Dinilai Oleh</div>
                        <div style="color: rgba(255,255,255,0.9); font-weight: 600;">
                            {{ $grade->gradedBy ? $grade->gradedBy->name : 'Sistem' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan -->
            <div>
                <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                    <h3 style="color: rgba(255,255,255,0.9); margin-bottom: 12px; font-size: 16px;">Catatan</h3>
                    <p style="color: rgba(255,255,255,0.8); line-height: 1.6;">
                        {{ $grade->notes ?? 'Tidak ada catatan khusus untuk penilaian ini.' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Tabel Kriteria Penilaian -->
        <div style="margin-top: 28px; padding-top: 28px; border-top: 1px solid rgba(255,255,255,0.1);">
            <h3 style="color: rgba(255,255,255,0.9); margin-bottom: 16px; font-size: 18px;">Skala Penilaian</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 12px;">
                <div style="background: #10b98120; border-left: 3px solid #10b981; padding: 12px; border-radius: 6px;">
                    <div style="color: #10b981; font-weight: 600;">85 - 100 = Sangat Baik</div>
                </div>
                <div style="background: #3b82f620; border-left: 3px solid #3b82f6; padding: 12px; border-radius: 6px;">
                    <div style="color: #3b82f6; font-weight: 600;">75 - 84 = Baik</div>
                </div>
                <div style="background: #f59e0b20; border-left: 3px solid #f59e0b; padding: 12px; border-radius: 6px;">
                    <div style="color: #f59e0b; font-weight: 600;">65 - 74 = Cukup</div>
                </div>
                <div style="background: #ef444420; border-left: 3px solid #ef4444; padding: 12px; border-radius: 6px;">
                    <div style="color: #ef4444; font-weight: 600;">< 65 = Kurang</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div style="margin-top: 28px; display: flex; gap: 12px; flex-wrap: wrap;">
            <a href="{{ route('grades.export') }}" class="btn-primary"><i class="fas fa-download"></i> Cetak ke Excel</a>
            <a href="{{ route('grades.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
        </div>
    </div>

    <!-- Tombol Kembali ke Dashboard -->
    <div style="margin-top: 28px; text-align: center;">
        <a href="{{ route('dashboard') }}" class="btn-back" style="display: inline-block; font-size: 15px; padding: 12px 24px;"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
@endsection
