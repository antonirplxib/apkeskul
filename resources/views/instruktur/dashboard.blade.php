@extends('layouts.app')

@section('title', 'Dashboard Instruktur')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard Instruktur</h1>
        <p>Selamat datang, {{ auth()->user()->name }}!</p>
    </div>
</div>

<div class="content-card">
    <h2 style="margin-bottom: 24px;">Menu Instruktur</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <a href="{{ route('instruktur.absen') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📝</div>
            <h3 style="margin-bottom: 8px;">Absen Siswa</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Input absensi siswa</p>
        </a>
        
        <a href="{{ route('instruktur.input-nilai') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📈</div>
            <h3 style="margin-bottom: 8px;">Input Nilai</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Input nilai siswa</p>
        </a>
        
        <a href="{{ route('instruktur.cetak-nilai-ekskul') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">🖨️</div>
            <h3 style="margin-bottom: 8px;">Cetak Nilai per Ekskul</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Cetak nilai per ekstrakurikuler</p>
        </a>
        
        <a href="{{ route('instruktur.registrasi-ekskul') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📋</div>
            <h3 style="margin-bottom: 8px;">Lihat Registrasi Ekskul</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Lihat pendaftar ekskul</p>
        </a>
        
        <a href="{{ route('instruktur.setujui-ekskul') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">✅</div>
            <h3 style="margin-bottom: 8px;">Setujui Ekskul</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Setujui pendaftaran siswa</p>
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
