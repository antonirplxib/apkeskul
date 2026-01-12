@extends('layouts.app')

@section('title', 'Kelola Users')

@section('content')
<div class="page-header">
    <div>
        <h1>Data Siswa</h1>
        <p>Lihat, edit, dan hapus akun siswa</p>
    </div>
    <a href="{{ route('admin.dashboard') }}" class="btn-back">← Kembali</a>
</div>

<div class="content-card">
    @if(session('success'))
        <div class="alert-success" style="margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    @if($students->isEmpty())
        <div class="empty-state">
            <div class="empty-icon">👥</div>
            <h2>Belum ada siswa</h2>
            <p>Tambah siswa dari kartu \"Tambah Siswa\" di dashboard.</p>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th style="padding: 8px; border-bottom: 1px solid rgba(255,255,255,0.1);">Nama</th>
                        <th style="padding: 8px; border-bottom: 1px solid rgba(255,255,255,0.1);">NIS</th>
                        <th style="padding: 8px; border-bottom: 1px solid rgba(255,255,255,0.1);">Kelas</th>
                        <th style="padding: 8px; border-bottom: 1px solid rgba(255,255,255,0.1);">Jurusan</th>
                        <th style="padding: 8px; border-bottom: 1px solid rgba(255,255,255,0.1);">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $student)
                        <tr>
                            <td style="padding: 8px;">
                                <form action="{{ route('admin.siswa.update', $student) }}" method="POST" id="form-{{ $student->id }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" value="{{ old('name', $student->name) }}" required
                                           data-row="{{ $student->id }}" class="row-input"
                                           style="width: 100%; padding: 6px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.2); color: #fff; font-size: 13px;" disabled>
                            </td>
                            <td style="padding: 8px;">
                                    <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" required
                                           data-row="{{ $student->id }}" class="row-input"
                                           style="width: 100%; padding: 6px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.2); color: #fff; font-size: 13px;" disabled>
                            </td>
                            <td style="padding: 8px;">
                                    <input type="text" name="class" value="{{ old('class', $student->class) }}"
                                           data-row="{{ $student->id }}" class="row-input"
                                           style="width: 100%; padding: 6px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.2); color: #fff; font-size: 13px;" disabled>
                            </td>
                            <td style="padding: 8px;">
                                    <input type="text" name="jurusan" value="{{ old('jurusan', $student->jurusan ?? '') }}"
                                           data-row="{{ $student->id }}" class="row-input"
                                           style="width: 100%; padding: 6px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.2); background: rgba(0,0,0,0.2); color: #fff; font-size: 13px;" disabled>
                            </td>
                            <td style="padding: 8px; white-space: nowrap;">
                                    <button type="button" onclick="enableEdit({{ $student->id }})" class="btn-primary" style="padding: 6px 10px; font-size: 12px;">Edit</button>
                                    <button type="submit" id="save-{{ $student->id }}" class="btn-primary" style="padding: 6px 10px; font-size: 12px; display:none; margin-top:4px;">Simpan</button>
                                </form>
                                <form action="{{ route('admin.siswa.destroy', $student) }}" method="POST" style="display:inline-block; margin-left: 4px;" onsubmit="return confirm('Hapus siswa ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger" style="padding: 6px 10px; font-size: 12px; background: #dc2626; border:none; border-radius:6px; color:#fff;">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 16px;">
            {{ $students->links() }}
        </div>
    @endif
</div>

<script>
    function enableEdit(rowId) {
        const inputs = document.querySelectorAll('input.row-input[data-row="' + rowId + '"]');
        inputs.forEach(input => input.removeAttribute('disabled'));
        const saveBtn = document.getElementById('save-' + rowId);
        if (saveBtn) saveBtn.style.display = 'inline-block';
    }
</script>
@endsection
