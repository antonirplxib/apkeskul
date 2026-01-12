@extends('layouts.app')

@section('title', 'Absen Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1>Absen Siswa</h1>
        <p>Input absensi siswa</p>
    </div>
    <a href="{{ route('instruktur.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div style="text-align: center; padding: 40px 20px;">
        <div style="font-size: 64px; margin-bottom: 20px;">✅</div>
        <h2 style="margin-bottom: 10px;">Sistem Absensi Terintegrasi</h2>
        <p style="color: rgba(255,255,255,0.7); font-size: 16px; margin-bottom: 30px;">Kelola absensi siswa dengan sistem yang lebih terstruktur</p>
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('absensi.index') }}" class="btn-primary">Lihat Data Absensi</a>
            <a href="{{ route('absensi.create') }}" class="btn-primary" style="background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);">+ Input Absensi Baru</a>
        </div>
    </div>
</div>
@endsection
