@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, {{ auth()->user()->name }}!</p>
    </div>
</div>

<div class="content-card">
    <h2 style="margin-bottom: 24px;">Menu Admin - Akses Penuh</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px;">
        <a href="{{ route('admin.users') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">👥</div>
            <h3 style="margin-bottom: 8px;">Kelola Users</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Manajemen pengguna sistem</p>
        </a>
        
        <a href="{{ route('admin.manage-ekskul') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">🎭</div>
            <h3 style="margin-bottom: 8px;">Kelola Ekskul</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Manajemen ekstrakurikuler</p>
        </a>
        
        <a href="{{ route('admin.manage-absen') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📋</div>
            <h3 style="margin-bottom: 8px;">Kelola Absen</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Manajemen absensi</p>
        </a>
        
        <a href="{{ route('admin.manage-nilai') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📊</div>
            <h3 style="margin-bottom: 8px;">Kelola Nilai</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Manajemen nilai siswa</p>
        </a>
        
        <a href="{{ route('admin.reports') }}" style="background: rgba(255,255,255,0.08); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block;">
            <div style="font-size: 32px; margin-bottom: 12px;">📈</div>
            <h3 style="margin-bottom: 8px;">Laporan</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Laporan sistem</p>
        </a>
        
        <a href="{{ route('siswa.absen') }}" style="background: rgba(59, 130, 246, 0.2); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block; border: 1px solid rgba(59, 130, 246, 0.3);">
            <div style="font-size: 32px; margin-bottom: 12px;">👁️</div>
            <h3 style="margin-bottom: 8px;">View Siswa</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Akses menu siswa</p>
        </a>
        
        <a href="{{ route('instruktur.absen') }}" style="background: rgba(34, 197, 94, 0.2); padding: 24px; border-radius: 12px; text-decoration: none; color: #fff; transition: all 0.3s; display: block; border: 1px solid rgba(34, 197, 94, 0.3);">
            <div style="font-size: 32px; margin-bottom: 12px;">👁️</div>
            <h3 style="margin-bottom: 8px;">View Instruktur</h3>
            <p style="color: rgba(255,255,255,0.7); font-size: 14px;">Akses menu instruktur</p>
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
