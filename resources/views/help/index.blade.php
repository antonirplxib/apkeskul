@extends('layouts.app')

@section('title', 'Bantuan & FAQ')

@section('content')
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i> Dashboard</a> > Bantuan & FAQ
    </div>

    <div class="page-header">
        <div>
            <h1>❓ Bantuan & FAQ</h1>
            <p>Baca panduan penggunaan dan jawaban untuk pertanyaan umum</p>
        </div>
    </div>

    <div class="content-card">
        <div style="margin-bottom: 32px;">
            <h2 style="margin-bottom: 24px; color: rgba(255,255,255,0.95); font-size: 24px;">Pertanyaan yang Sering Diajukan</h2>
            
            @foreach ($faqs as $faq)
                <details style="margin-bottom: 16px; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; padding: 16px; background: rgba(255,255,255,0.02); cursor: pointer;">
                    <summary style="font-weight: 600; color: rgba(255,255,255,0.9); outline: none; user-select: none;">
                        <i class="fas fa-chevron-right" style="margin-right: 10px; display: inline-block; transition: transform 0.3s;"></i>
                        {{ $faq['question'] }}
                    </summary>
                    <div style="margin-top: 12px; padding-top: 12px; border-top: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.8); line-height: 1.6;">
                        {{ $faq['answer'] }}
                    </div>
                </details>
            @endforeach
        </div>

        <div style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 28px;">
            <h3 style="margin-bottom: 16px; color: rgba(255,255,255,0.95);">Butuh Bantuan Lebih Lanjut?</h3>
            <p style="color: rgba(255,255,255,0.8); margin-bottom: 16px;">
                Jika Anda tidak menemukan jawaban yang Anda cari, silakan hubungi tim support kami atau kunjungi dokumentasi lengkap di website kami.
            </p>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <a href="mailto:support@eskul.com" class="btn-primary"><i class="fas fa-envelope"></i> Hubungi Support</a>
                <a href="{{ route('dashboard') }}" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
            </div>
        </div>
    </div>

    <style>
        details > summary::-webkit-details-marker {
            display: none;
        }
        
        details[open] summary i {
            transform: rotate(90deg);
        }
    </style>
@endsection
