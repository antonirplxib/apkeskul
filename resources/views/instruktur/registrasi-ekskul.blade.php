@extends('layouts.app')

@section('title', 'Lihat Registrasi Ekskul')

@section('content')
<div class="page-header">
    <div>
        <h1>Lihat Registrasi Ekskul</h1>
        <p>Daftar pendaftar ekstrakurikuler</p>
    </div>
    <a href="{{ route('instruktur.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">📋</div>
        <h2>Registrasi Ekskul</h2>
        <p>Halaman untuk melihat pendaftar ekstrakurikuler</p>
        <a href="#" class="btn-primary">Lihat Data</a>
    </div>
</div>
@endsection
