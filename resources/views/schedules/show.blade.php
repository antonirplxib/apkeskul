@extends('layouts.app')

@section('title', 'Detail Jadwal')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > 
        <a href="{{ route('schedules.index') }}">Jadwal Kegiatan</a> > Detail
    </div>

    <div class="page-header">
        <div>
            <h1>📅 Detail Jadwal</h1>
            <p>Informasi lengkap tentang jadwal kegiatan</p>
        </div>
        <a href="{{ route('schedules.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">📅</div>
            <h2>Jadwal Tidak Ditemukan</h2>
            <p>Jadwal yang Anda cari tidak tersedia.</p>
        </div>
    </div>
@endsection
