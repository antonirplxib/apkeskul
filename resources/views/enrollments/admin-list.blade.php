@extends('layouts.app')

@section('title', 'Kelola Pendaftaran Eskul - Admin')

@section('content')
    <div class="page-header">
        <div>
            <h1>Kelola Pendaftaran Ekstrakurikuler</h1>
            <p>Setujui atau tolak pendaftaran peserta kegiatan ekstrakurikuler.</p>
        </div>
        <div>
            <a href="{{ route('dashboard') }}" class="btn-back">Kembali ke Dashboard</a>
        </div>
    </div>

    <div class="content-card">
        @if($enrollments->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h2>Tidak ada pendaftaran</h2>
                <p>Semua pendaftaran sudah diproses.</p>
            </div>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse: collapse; color: #fff;">
                    <thead>
                        <tr style="text-align:left; border-bottom:1px solid rgba(255,255,255,0.06);">
                            <th style="padding:12px">Peserta</th>
                            <th style="padding:12px">Kegiatan</th>
                            <th style="padding:12px">Guru</th>
                            <th style="padding:12px">Hari</th>
                            <th style="padding:12px">Status</th>
                            <th style="padding:12px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enrollments as $enr)
                            <tr style="border-bottom:1px solid rgba(255,255,255,0.03); {{ $enr->status === 'pending' ? 'background: rgba(255,255,255,0.02);' : '' }}">
                                <td style="padding:12px">{{ $enr->user->name }}</td>
                                <td style="padding:12px">{{ $enr->schedule->activity_name }}</td>
                                <td style="padding:12px">{{ $enr->schedule->teacher_name ?? ($enr->schedule->teacher->name ?? '-') }}</td>
                                <td style="padding:12px">{{ $enr->schedule->day }}</td>
                                <td style="padding:12px">
                                    @if($enr->status === 'approved')
                                        <span style="background: rgba(34, 197, 94, 0.3); color: #86efac; padding: 4px 8px; border-radius: 4px; font-size: 12px;">✓ Disetujui</span>
                                    @elseif($enr->status === 'pending')
                                        <span style="background: rgba(251, 146, 60, 0.3); color: #fdba74; padding: 4px 8px; border-radius: 4px; font-size: 12px;">⏳ Menunggu</span>
                                    @else
                                        <span style="background: rgba(239, 68, 68, 0.3); color: #fca5a5; padding: 4px 8px; border-radius: 4px; font-size: 12px;">✗ Ditolak</span>
                                    @endif
                                </td>
                                <td style="padding:12px">
                                    @if($enr->status === 'pending')
                                        <form action="{{ route('admin.enrollments.approve', $enr->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-back" style="margin-right:4px; background: rgba(34, 197, 94, 0.2); color: #86efac; border: 1px solid rgba(34, 197, 94, 0.3);">Setujui</button>
                                        </form>
                                        <form action="{{ route('admin.enrollments.reject', $enr->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="btn-back" style="background: rgba(239, 68, 68, 0.2); color: #fca5a5; border: 1px solid rgba(239, 68, 68, 0.3);">Tolak</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
