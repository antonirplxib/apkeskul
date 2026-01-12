@extends('layouts.app')

@section('title', 'Penilaian ESKUL')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > Penilaian ESKUL
    </div>

    <div class="page-header">
        <div>
            <h1>📊 Penilaian ESKUL</h1>
            <p>Lihat nilai penilaian Anda dalam kegiatan ekstrakurikuler</p>
        </div>
        <div style="display: flex; gap: 12px;">
            @if($grades->count() > 0)
                <a href="{{ route('grades.export') }}" class="btn-primary"><i class="fas fa-download"></i> Cetak ke Excel</a>
            @endif
            <a href="{{ route('grades.create') }}" class="btn-primary"><i class="fas fa-plus"></i> Tambah Penilaian</a>
        </div>
    </div>

    <div class="content-card">
        @if($grades->count() > 0)
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: rgba(255,255,255,0.08); border-bottom: 2px solid rgba(255,255,255,0.1);">
                            <th style="padding: 16px; text-align: left; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">No</th>
                            @if(auth()->user()->role === 'admin')
                                <th style="padding: 16px; text-align: left; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">Nama Siswa</th>
                            @endif
                            <th style="padding: 16px; text-align: left; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">Nama Kegiatan</th>
                            <th style="padding: 16px; text-align: center; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">Nilai</th>
                            <th style="padding: 16px; text-align: left; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">Kategori</th>
                            <th style="padding: 16px; text-align: left; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">Catatan</th>
                            <th style="padding: 16px; text-align: left; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">Tanggal</th>
                            <th style="padding: 16px; text-align: center; color: rgba(255,255,255,0.9); font-weight: 600; border: 1px solid rgba(255,255,255,0.05);">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($grades as $index => $grade)
                            @php
                                $category = '';
                                $categoryColor = '';
                                if ($grade->value >= 85) {
                                    $category = 'Sangat Baik';
                                    $categoryColor = '#10b981';
                                } elseif ($grade->value >= 75) {
                                    $category = 'Baik';
                                    $categoryColor = '#3b82f6';
                                } elseif ($grade->value >= 65) {
                                    $category = 'Cukup';
                                    $categoryColor = '#f59e0b';
                                } else {
                                    $category = 'Kurang';
                                    $categoryColor = '#ef4444';
                                }
                            @endphp
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.05); hover: background rgba(255,255,255,0.02);">
                                <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.8);">{{ $index + 1 }}</td>
                                @if(auth()->user()->role === 'admin')
                                    <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.9); font-weight: 500;">
                                        {{ $grade->user ? $grade->user->name : 'N/A' }}
                                    </td>
                                @endif
                                <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.9); font-weight: 500;">{{ $grade->activity_name }}</td>
                                <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05); text-align: center;">
                                    <span style="background: linear-gradient(135deg, #7c8cff 0%, #9a6bff 100%); color: white; padding: 6px 12px; border-radius: 20px; font-weight: 600; display: inline-block;">
                                        {{ $grade->value }}
                                    </span>
                                </td>
                                <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05);">
                                    <span style="background: {{ $categoryColor }}20; color: {{ $categoryColor }}; padding: 6px 12px; border-radius: 6px; display: inline-block; border-left: 3px solid {{ $categoryColor }}; font-size: 13px; font-weight: 500;">
                                        {{ $category }}
                                    </span>
                                </td>
                                <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.7); font-size: 13px;">
                                    {{ $grade->notes ?? '-' }}
                                </td>
                                <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05); color: rgba(255,255,255,0.7); font-size: 13px;">
                                    {{ $grade->graded_at ? $grade->graded_at->format('d M Y') : '-' }}
                                </td>
                                <td style="padding: 14px 16px; border: 1px solid rgba(255,255,255,0.05); text-align: center;">
                                    <div style="display: flex; gap: 8px; justify-content: center;">
                                        <a href="{{ route('grades.show', $grade->id) }}" style="color: #7c8cff; text-decoration: none; font-size: 13px; padding: 4px 8px; border-radius: 4px; transition: all 0.3s;" title="Lihat"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('grades.edit', $grade->id) }}" style="color: #3b82f6; text-decoration: none; font-size: 13px; padding: 4px 8px; border-radius: 4px; transition: all 0.3s;" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus penilaian ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; text-decoration: none; font-size: 13px; padding: 4px 8px; border-radius: 4px; transition: all 0.3s;" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 28px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                @php
                    $totalValue = $grades->sum('value');
                    $averageValue = $grades->count() > 0 ? round($totalValue / $grades->count(), 2) : 0;
                @endphp
                
                <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 8px;">Rata-rata Nilai</div>
                    <div style="font-size: 28px; font-weight: 700; color: #fff;">{{ $averageValue }}</div>
                </div>
                
                <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 8px;">Total Kegiatan</div>
                    <div style="font-size: 28px; font-weight: 700; color: #fff;">{{ $grades->count() }}</div>
                </div>
                
                <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 8px;">Nilai Tertinggi</div>
                    <div style="font-size: 28px; font-weight: 700; color: #fff;">{{ $grades->max('value') ?? '-' }}</div>
                </div>
                
                <div style="background: rgba(255,255,255,0.03); padding: 16px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1);">
                    <div style="color: rgba(255,255,255,0.6); font-size: 13px; margin-bottom: 8px;">Nilai Terendah</div>
                    <div style="font-size: 28px; font-weight: 700; color: #fff;">{{ $grades->min('value') ?? '-' }}</div>
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">📊</div>
                <h2>Belum Ada Penilaian</h2>
                <p>Anda belum memiliki nilai penilaian dari kegiatan ekstrakurikuler manapun. Nilai akan muncul di sini setelah guru mengisi penilaian Anda.</p>
            </div>
        @endif
    </div>

    <!-- Tombol Kembali ke Dashboard -->
    <div style="margin-top: 28px; text-align: center;">
        <a href="{{ route('dashboard') }}" class="btn-back" style="display: inline-block; font-size: 15px; padding: 12px 24px;"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
    </div>
@endsection
