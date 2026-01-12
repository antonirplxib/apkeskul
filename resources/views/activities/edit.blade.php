@extends('layouts.app')

@section('title', 'Ubah Kegiatan')

@section('content')
    <div class="page-header">
        <div>
            <h1>Ubah Kegiatan</h1>
            <p>Perbarui informasi jadwal dan guru pengampu.</p>
        </div>
        <div>
            <a href="{{ route('activities.index') }}" class="btn-back">Kembali ke Kegiatan</a>
        </div>
    </div>

    <div class="content-card">
        <form action="{{ route('activities.update', $activity->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div style="display:flex; flex-direction:column; gap:12px;">
                <label>Kegiatan / Nama Eskul</label>
                <input type="text" name="activity_name" value="{{ old('activity_name', $activity->activity_name) }}" required style="padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background:transparent; color:#fff;">

                <label>Guru Pengampu</label>
                <select name="teacher_id" class="optional" style="padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); color:#fff;">
                    <option value="">-- Pilih Guru (opsional) --</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ (old('teacher_id', $activity->teacher_id) == $t->id) ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>

                <label>Hari</label>
                <select name="day" required style="padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background:transparent; color:#fff;">
                    <option value="">-- Pilih Hari --</option>
                    @php $days = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu']; @endphp
                    @foreach($days as $d)
                        <option value="{{ $d }}" {{ (old('day', $activity->day) == $d) ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>

                <div style="display:flex; gap:8px;">
                    <div style="flex:1">
                        <label>Mulai</label>
                        <input type="time" name="start_time" value="{{ old('start_time', $activity->start_time) }}" required style="padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background:transparent; color:#fff; width:100%;">
                    </div>
                    <div style="flex:1">
                        <label>Selesai</label>
                        <input type="time" name="end_time" value="{{ old('end_time', $activity->end_time) }}" required style="padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); background:transparent; color:#fff; width:100%;">
                    </div>
                </div>

                <label>Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $activity->location) }}" class="optional" style="padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); color:#fff;">

                <label>Deskripsi (opsional)</label>
                <textarea name="description" rows="4" class="optional" style="padding:10px; border-radius:8px; border:1px solid rgba(255,255,255,0.06); color:#fff;">{{ old('description', $activity->description) }}</textarea>

                <div>
                    <button type="submit" class="btn-primary">Perbarui Kegiatan</button>
                </div>
            </div>
        </form>
    </div>
@endsection
