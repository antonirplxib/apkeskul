@extends('layouts.app')

@section('title', 'Daftar Peserta')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > Daftar Peserta
    </div>

    <div class="page-header">
        <div>
            <h1>👥 Daftar Peserta</h1>
            <p>Kelola dan pantau daftar peserta untuk setiap kegiatan ekstrakurikuler</p>
        </div>
    </div>

    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h2>Daftar Peserta Kosong</h2>
            <p>Belum ada peserta yang terdaftar. Mulai daftarkan peserta untuk kegiatan ekstrakurikuler.</p>
        </div>
    </div>
@endsection
