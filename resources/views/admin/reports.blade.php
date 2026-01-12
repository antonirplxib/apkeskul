@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
<div class="page-header">
    <div>
        <h1>Laporan</h1>
        <p>Laporan sistem</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">📈</div>
        <h2>Laporan Sistem</h2>
        <p>Halaman untuk melihat laporan lengkap sistem</p>
        <a href="#" class="btn-primary">Generate Laporan</a>
    </div>
</div>
@endsection
