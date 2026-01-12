@extends('layouts.app')

@section('title', 'Kelola Ekskul')

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Ekskul</h1>
        <p>Manajemen ekstrakurikuler</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">🎭</div>
        <h2>Manajemen Ekskul</h2>
        <p>Halaman untuk mengelola semua ekstrakurikuler</p>
        <a href="#" class="btn-primary">Tambah Ekskul</a>
    </div>
</div>
@endsection
