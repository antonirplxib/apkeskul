@extends('layouts.app')

@section('title', 'Input Nilai')

@section('content')
<div class="page-header">
    <div>
        <h1>Input Nilai</h1>
        <p>Input nilai siswa</p>
    </div>
    <a href="{{ route('instruktur.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">📈</div>
        <h2>Input Nilai Siswa</h2>
        <p>Halaman untuk input nilai siswa oleh instruktur</p>
        <a href="#" class="btn-primary">Input Nilai</a>
    </div>
</div>
@endsection
