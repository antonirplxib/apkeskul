@extends('layouts.app')

@section('title', 'Pengaturan Profil')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > Pengaturan Profil
    </div>

    <div class="page-header">
        <div>
            <h1>⚙️ Pengaturan Profil</h1>
            <p>Update informasi profil, email, dan password akun Anda</p>
        </div>
    </div>

    <div class="content-card">
        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                @error('name')
                    <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                @error('email')
                    <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 24px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Nomor Telepon</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                @error('phone')
                    <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                @enderror
            </div>

            <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 24px; margin-top: 24px;">
                <h3 style="margin-bottom: 16px; color: rgba(255,255,255,0.9);">Ubah Password (Opsional)</h3>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Password Baru</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                    @error('password')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.9);">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" placeholder="Konfirmasi password baru" style="width: 100%; padding: 12px; border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; background: rgba(255,255,255,0.05); color: #fff; font-family: inherit;">
                    @error('password_confirmation')
                        <span style="color: #fca5a5; font-size: 13px;">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="margin-top: 28px; display: flex; gap: 12px;">
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
                <a href="{{ route('dashboard') }}" class="btn-back"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>
@endsection
