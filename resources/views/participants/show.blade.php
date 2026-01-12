@extends('layouts.app')

@section('title', 'Detail Peserta')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > 
        <a href="{{ route('participants.index') }}">Daftar Peserta</a> > Detail
    </div>

    <div class="page-header">
        <div>
            <h1>👥 Detail Peserta</h1>
            <p>Informasi lengkap tentang peserta ekstrakurikuler</p>
        </div>
        <a href="{{ route('participants.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h2>Peserta Tidak Ditemukan</h2>
            <p>Peserta yang Anda cari tidak tersedia.</p>
        </div>
    </div>
@endsection
