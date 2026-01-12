@extends('layouts.app')

@section('title', 'Cetak Nilai per Ekskul')

@section('content')
<div class="page-header">
    <div>
        <h1>Cetak Nilai per Ekskul</h1>
        <p>Cetak nilai per ekstrakurikuler</p>
    </div>
    <a href="{{ route('instruktur.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    <div class="empty-state">
        <div class="empty-icon">🖨️</div>
        <h2>Cetak Nilai Ekskul</h2>
        <p>Halaman untuk mencetak nilai per ekstrakurikuler</p>
        <a href="#" class="btn-primary">Cetak Nilai</a>
    </div>
</div>
@endsection
