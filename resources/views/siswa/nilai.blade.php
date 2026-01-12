@extends('layouts.app')

@section('title', 'Lihat Nilai')

@section('content')
<div class="page-header">
    <div>
        <h1>Lihat Nilai</h1>
        <p>Nilai-nilai Anda</p>
    </div>
    <a href="{{ route('siswa.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">📊</div>
        <h2>Data Nilai</h2>
        <p>Halaman untuk menampilkan nilai siswa</p>
        <a href="#" class="btn-primary">Refresh Data</a>
    </div>
</div>
@endsection
