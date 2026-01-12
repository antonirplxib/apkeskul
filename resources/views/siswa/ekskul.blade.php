@extends('layouts.app')

@section('title', 'Daftar Ekskul')

@section('content')
<div class="page-header">
    <div>
        <h1>Daftar Ekskul</h1>
        <p>Pilih ekstrakurikuler yang Anda minati</p>
    </div>
    <a href="{{ route('siswa.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">🎭</div>
        <h2>Ekstrakurikuler</h2>
        <p>Halaman untuk mendaftar ekstrakurikuler</p>
        <a href="#" class="btn-primary">Lihat Ekskul</a>
    </div>
</div>
@endsection
