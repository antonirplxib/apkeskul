@extends('layouts.app')

@section('title', 'Laporan & Statistik')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > Laporan & Statistik
    </div>

    <div class="page-header">
        <div>
            <h1>📊 Laporan & Statistik</h1>
            <p>Dapatkan laporan lengkap dan statistik partisipasi peserta per kegiatan</p>
        </div>
    </div>

    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">📊</div>
            <h2>Laporan Kosong</h2>
            <p>Belum ada laporan yang tersedia. Silakan tunggu hingga kegiatan ekstrakurikuler dimulai.</p>
        </div>
    </div>
@endsection
