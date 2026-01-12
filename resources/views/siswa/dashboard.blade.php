@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard Siswa</h1>
        <p>Selamat datang, {{ auth()->user()->name }}!</p>
    </div>
</div>

<div class="content-card">
    <h2 style="margin-bottom: 24px;">Menu Siswa</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <a href="{{ route('siswa.absen') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📋</div>
            <h3 style="margin-bottom: 8px;">Lihat Absen</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Lihat riwayat kehadiran Anda</p>
        </a>
        
        <a href="{{ route('siswa.nilai') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📊</div>
            <h3 style="margin-bottom: 8px;">Lihat Nilai</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Lihat nilai-nilai Anda</p>
        </a>
        
        <a href="{{ route('siswa.cetak-nilai') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">🖨️</div>
            <h3 style="margin-bottom: 8px;">Cetak Nilai</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Cetak raport nilai</p>
        </a>
        
        <a href="{{ route('siswa.ekskul') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">🎭</div>
            <h3 style="margin-bottom: 8px;">Daftar Ekskul</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Daftar ekstrakurikuler</p>
        </a>
    </div>
</div>

<style>
    a:hover {
        transform: translateY(-4px);
        background: rgba(255,255,255,0.12) !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    }
</style>
@endsection
