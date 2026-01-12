@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')
<div class="page-header">
    <div>
        <h1>Data Absensi</h1>
        <p>Manajemen absensi siswa</p>
    </div>
    <div>
        <a href="{{ route('absensi.create') }}" class="btn-primary">+ Tambah Absensi</a>
    </div>
</div>

<div class="content-card">
    <!-- Filter Form -->
    <form method="GET" style="margin-bottom: 24px; display: flex; gap: 12px; flex-wrap: wrap;">
        <input type="date" name="date" value="{{ request('date') }}" style="padding: 8px 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; border-radius: 6px;">
        <select name="activity_id" style="padding: 8px 12px; border: 1px solid rgba(255,255,255,0.2); background: rgba(255,255,255,0.1); color: #fff; border-radius: 6px;">
            <option value="">Semua Eskul/Kegiatan</option>
            @if($activities->isNotEmpty())
                @foreach($activities as $activity)
                    <option value="{{ $activity->id }}" {{ request('activity_id') == $activity->id ? 'selected' : '' }}>{{ $activity->name }}</option>
                @endforeach
            @else
                <option value="" disabled>Belum ada eskul/kegiatan</option>
            @endif
        </select>
        <button type="submit" class="btn-primary">Filter</button>
        <a href="{{ route('absensi.index') }}" class="btn-back">Reset</a>
    </form>

    <!-- Absensi Table -->
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: rgba(255,255,255,0.1);">
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">Tanggal</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">Nama Siswa (NIS)</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">Eskul/Kegiatan</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">Status</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">Keterangan</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">Diinput Oleh</th>
                    <th style="padding: 12px; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.1);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($absensis as $absensi)
                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                        <td style="padding: 12px;">{{ $absensi->tanggal->format('d/m/Y') }}</td>
                        <td style="padding: 12px;">{{ $absensi->user->name }} ({{ $absensi->user->nis ?? 'Tidak ada' }})</td>
                        <td style="padding: 12px;">{{ $absensi->activity ? $absensi->activity->name : '-' }}</td>
                        <td style="padding: 12px;">
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; 
                                @if($absensi->status == 'hadir') background: rgba(34, 197, 94, 0.2); color: #86efac;
                                @elseif($absensi->status == 'izin') background: rgba(251, 191, 36, 0.2); color: #fde047;
                                @elseif($absensi->status == 'sakit') background: rgba(59, 130, 246, 0.2); color: #93c5fd;
                                @else background: rgba(239, 68, 68, 0.2); color: #fca5a5;
                                @endif">
                                {{ ucfirst($absensi->status) }}
                            </span>
                        </td>
                        <td style="padding: 12px;">{{ $absensi->keterangan ?? '-' }}</td>
                        <td style="padding: 12px;">{{ $absensi->inputBy ? $absensi->inputBy->name : '-' }}</td>
                        <td style="padding: 12px;">
                            <a href="{{ route('absensi.edit', $absensi) }}" style="color: #60a5fa; text-decoration: none; margin-right: 8px;">Edit</a>
                            <form method="POST" action="{{ route('absensi.destroy', $absensi) }}" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: none; border: none; color: #f87171; cursor: pointer;" onclick="return confirm('Hapus absensi ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 40px; text-align: center; color: rgba(255,255,255,0.6);">
                            Belum ada data absensi
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($absensis->hasPages())
        <div style="margin-top: 24px; text-align: center;">
            {{ $absensis->links() }}
        </div>
    @endif
</div>
@endsection
