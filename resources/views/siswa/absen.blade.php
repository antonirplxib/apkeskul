@extends('layouts.app')

@section('title', 'Lihat Absen')

@section('content')
<div class="page-header">
    <div>
        <h1>Lihat Absen</h1>
        <p>Riwayat kehadiran Anda</p>
    </div>
    <a href="{{ route('siswa.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h2>Data Absen</h2>
        <p>Halaman untuk menampilkan riwayat absensi siswa</p>
        <a href="#" class="btn-primary">Refresh Data</a>
    </div>
</div>
@endsection
