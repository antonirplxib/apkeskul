@extends('layouts.app')

@section('title', 'Kegiatan')

@section('content')
    <div class="page-header">
        <div>
            <h1>Kegiatan / Eskul</h1>
            <p>Kelola kegiatan ekstrakurikuler: tambah atau hapus jadwal.</p>
        </div>
        <div>
            <a href="{{ route('activities.create') }}" class="btn-primary">+ Tambah Kegiatan</a>
        </div>
    </div>

    <div class="content-card">
        @if($activities->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📅</div>
                <h2>Belum ada kegiatan</h2>
                <p>Tambahkan kegiatan eskul baru untuk menampilkan jadwal dan guru pengampu.</p>
                <a href="{{ route('activities.create') }}" class="btn-primary">Tambah Kegiatan</a>
            </div>
        @else
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse: collapse; color: #fff;">
                    <thead>
                        <tr style="text-align:left; border-bottom:1px solid rgba(255,255,255,0.06);">
                            <th style="padding:12px">Nama Eskul</th>
                            <th style="padding:12px">Guru</th>
                            <th style="padding:12px">Waktu</th>
                            <th style="padding:12px">Hari</th>
                            <th style="padding:12px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $act)
                            <tr style="border-bottom:1px solid rgba(255,255,255,0.03);">
                                <td style="padding:12px">{{ $act->activity_name }}</td>
                                <td style="padding:12px">{{ $act->teacher_name ?? ($act->teacher->name ?? '-') }}</td>
                                <td style="padding:12px">{{ $act->start_time }} - {{ $act->end_time }}</td>
                                <td style="padding:12px">{{ $act->day ?? (optional($act->date)->format('Y-m-d') ?? '-') }}</td>
                                <td style="padding:12px">
                                    <form action="{{ route('activities.destroy', $act->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-back" onclick="return confirm('Hapus kegiatan ini?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
