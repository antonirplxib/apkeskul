@extends('layouts.app')

@section('title', 'Daftar Eskul')

@section('content')
    <div class="page-header">
        <div>
            <h1>Daftar Kegiatan Ekstrakurikuler</h1>
            <p>Kelola pendaftaran kegiatan eskul Anda. Maksimal 4 kegiatan per orang.</p>
        </div>
        <div>
            <a href="{{ route('enrollments.create') }}" class="btn-primary">+ Daftar Kegiatan Baru</a>
        </div>
    </div>

    <div class="content-card" style="margin-bottom: 20px;">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div style="background: rgba(34, 197, 94, 0.1); padding: 16px; border-radius: 8px; border: 1px solid rgba(34, 197, 94, 0.3);">
                <div style="color: #86efac; font-size: 12px; text-transform: uppercase; margin-bottom: 4px;">Disetujui</div>
                <div style="color: #fff; font-size: 28px; font-weight: 700;">{{ $totalEnrolled }}/4</div>
            </div>
            <div style="background: rgba(251, 146, 60, 0.1); padding: 16px; border-radius: 8px; border: 1px solid rgba(251, 146, 60, 0.3);">
                <div style="color: #fdba74; font-size: 12px; text-transform: uppercase; margin-bottom: 4px;">Menunggu</div>
                <div style="color: #fff; font-size: 28px; font-weight: 700;">{{ $enrollments->where('status', 'pending')->count() }}</div>
            </div>
        </div>
    </div>

    <div class="content-card">
        @if($enrollments->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <h2>Belum ada pendaftaran</h2>
                <p>Daftarkan diri Anda ke kegiatan ekstrakurikuler yang tersedia.</p>
                <a href="{{ route('enrollments.create') }}" class="btn-primary">Daftar Sekarang</a>
            </div>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse: collapse; color: #fff;">
                    <thead>
                        <tr style="text-align:left; border-bottom:1px solid rgba(255,255,255,0.06);">
                            <th style="padding:12px">Kegiatan</th>
                            <th style="padding:12px">Guru</th>
                            <th style="padding:12px">Hari</th>
                            <th style="padding:12px">Waktu</th>
                            <th style="padding:12px">Status</th>
                            <th style="padding:12px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enrollments as $enr)
                            <tr style="border-bottom:1px solid rgba(255,255,255,0.03);">
                                <td style="padding:12px">{{ $enr->schedule->activity_name }}</td>
                                <td style="padding:12px">{{ $enr->schedule->teacher_name ?? ($enr->schedule->teacher->name ?? '-') }}</td>
                                <td style="padding:12px">{{ $enr->schedule->day }}</td>
                                <td style="padding:12px">{{ $enr->schedule->start_time }} - {{ $enr->schedule->end_time }}</td>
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
                                        <form action="{{ route('enrollments.destroy', $enr->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-back" onclick="return confirm('Batalkan pendaftaran?')">Batalkan</button>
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
