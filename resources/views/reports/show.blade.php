@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > 
        <a href="{{ route('reports.index') }}">Laporan & Statistik</a> > Detail
    </div>

    <div class="page-header">
        <div>
            <h1>📊 Detail Laporan</h1>
            <p>Informasi lengkap tentang laporan dan statistik</p>
        </div>
        <a href="{{ route('reports.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">📊</div>
            <h2>Laporan Tidak Ditemukan</h2>
            <p>Laporan yang Anda cari tidak tersedia.</p>
        </div>
    </div>
@endsection
