@extends('layouts.app')

@section('title', 'Kelola Nilai')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Nilai</h1>
        <p>Manajemen nilai siswa</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">📊</div>
        <h2>Manajemen Nilai</h2>
        <p>Halaman untuk mengelola nilai semua siswa</p>
        <a href="#" class="btn-primary">Lihat Data Nilai</a>
    </div>
</div>
@endsection
