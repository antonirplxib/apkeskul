@extends('layouts.app')

@section('title', 'Daftar Kegiatan Baru')

@section('content')
    <div class="page-header">
        <div>
            <h1>Daftar Kegiatan Ekstrakurikuler Baru</h1>
            <p>Pilih kegiatan yang ingin Anda ikuti. Tersisa: {{ 4 - $approvedCount }} slot.</p>
        </div>
        <div>
            <a href="{{ route('enrollments.index') }}" class="btn-back">Kembali</a>
        </div>
    </div>

    <div class="content-card">
        @if($schedules->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">📅</div>
                <h2>Tidak ada kegiatan tersedia</h2>
                <p>Saat ini belum ada kegiatan ekstrakurikuler yang dapat didaftarkan.</p>
            </div>
        @else
            <div style="display: grid; gap: 16px;">
                @foreach($schedules as $sched)
                    @php
                        $isEnrolled = in_array($sched->id, $userScheduleIds);
                    @endphp
                    <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.06); display: flex; justify-content: space-between; align-items: center;">
                        <div>
                            <h3 style="color: #fff; margin-bottom: 4px;">{{ $sched->activity_name }}</h3>
                            <p style="color: rgba(255,255,255,0.7); font-size: 14px; margin-bottom: 8px;">
                                👨‍🏫 {{ $sched->teacher_name ?? ($sched->teacher->name ?? '-') }} • 📅 {{ $sched->day }} • 🕐 {{ $sched->start_time }} - {{ $sched->end_time }}
                            </p>
                            @if($sched->location)
                                <p style="color: rgba(255,255,255,0.6); font-size: 13px;">📍 {{ $sched->location }}</p>
                            @endif
                        </div>
                        @if($isEnrolled)
                            <div style="background: rgba(99, 102, 241, 0.2); color: #a5b4fc; padding: 8px 16px; border-radius: 6px; font-size: 12px;">
                                ✓ Sudah didaftar
                            </div>
                        @else
                            <form action="{{ route('enrollments.store') }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="schedule_id" value="{{ $sched->id }}">
                                <button type="submit" class="btn-primary">Daftar</button>
                            </form>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
