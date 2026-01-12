@extends('layouts.app')

@section('title', 'Cetak Nilai')

@section('content')
<div class="page-header">
    <div>
        <h1>Cetak Nilai</h1>
        <p>Cetak raport nilai</p>
    </div>
    <a href="{{ route('siswa.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">🖨️</div>
        <h2>Cetak Raport</h2>
        <p>Halaman untuk mencetak nilai siswa</p>
        <a href="#" class="btn-primary">Cetak Sekarang</a>
    </div>
</div>
@endsection
