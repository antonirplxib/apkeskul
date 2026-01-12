@extends('layouts.app')

@section('title', 'Jadwal Kegiatan')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > Jadwal Kegiatan
    </div>

    <div class="page-header">
        <div>
            <h1>📅 Jadwal Kegiatan</h1>
            <p>Atur dan lihat jadwal pelaksanaan kegiatan ekstrakurikuler dengan kalender</p>
        </div>
    </div>

    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">📅</div>
            <h2>Jadwal Kosong</h2>
            <p>Belum ada jadwal kegiatan yang dijadwalkan. Silakan hubungi admin untuk menambahkan jadwal.</p>
        </div>
    </div>
@endsection
