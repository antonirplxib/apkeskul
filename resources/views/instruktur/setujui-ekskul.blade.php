@extends('layouts.app')

@section('title', 'Setujui Ekskul')

@section('content')
<div class="page-header">
    <div>
        <h1>Setujui Ekskul</h1>
        <p>Setujui pendaftaran siswa</p>
    </div>
    <a href="{{ route('instruktur.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">✅</div>
        <h2>Setujui Pendaftaran</h2>
        <p>Halaman untuk menyetujui pendaftaran siswa ke ekskul</p>
        <a href="#" class="btn-primary">Proses Persetujuan</a>
    </div>
</div>
@endsection
