@extends('layouts.app')

@section('title', 'Detail Kegiatan')

@section('content')
    <div class="page-header">
        <div>
            <h1>Detail Kegiatan</h1>
            <p>Informasi lengkap jadwal dan guru pengampu.</p>
        </div>
        <div>
            <a href="{{ route('activities.index') }}" class="btn-back">Kembali ke Kegiatan</a>
        </div>
    </div>

    <div class="content-card">
        <h2 style="color:#fff; margin-bottom:8px">{{ $activity->activity_name }}</h2>
        <p style="color:rgba(255,255,255,0.8); margin-bottom:12px">{{ $activity->description ?? '-' }}</p>

        <ul style="list-style:none; padding:0; color:#fff;">
            <li><strong>Hari:</strong> {{ $activity->day ?? (optional($activity->date)->format('Y-m-d') ?? '-') }}</li>
            <li><strong>Waktu:</strong> {{ $activity->start_time }} - {{ $activity->end_time }}</li>
            <li><strong>Guru:</strong> {{ $activity->teacher_name ?? ($activity->teacher->name ?? '-') }}</li>
            <li><strong>Lokasi:</strong> {{ $activity->location ?? '-' }}</li>
        </ul>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Detail Kegiatan')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > 
        <a href="{{ route('activities.index') }}">Daftar Kegiatan</a> > Detail
    </div>

    <div class="page-header">
        <div>
            <h1>📋 Detail Kegiatan</h1>
            <p>Informasi lengkap tentang kegiatan ekstrakurikuler</p>
        </div>
        <a href="{{ route('activities.index') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="content-card">
        <div class="empty-state">
            <div class="empty-icon">📋</div>
            <h2>Kegiatan Tidak Ditemukan</h2>
            <p>Kegiatan yang Anda cari tidak tersedia.</p>
        </div>
    </div>
@endsection
