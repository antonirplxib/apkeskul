<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelpController extends Controller
{
    /**
     * Display help and FAQ page
     */
    public function index()
    {
        $faqs = [
            [
                'question' => 'Bagaimana cara mendaftar di aplikasi ESKUL?',
                'answer' => 'Anda dapat mendaftar dengan mengklik tombol "Daftar" di halaman login dan mengisi formulir pendaftaran sesuai dengan peran Anda (siswa atau guru ekstrakurikuler).'
            ],
            [
                'question' => 'Bagaimana cara melihat daftar kegiatan ekstrakurikuler?',
                'answer' => 'Setelah login, klik menu "Daftar Kegiatan" untuk melihat semua kegiatan ekstrakurikuler yang tersedia di sekolah Anda.'
            ],
            [
                'question' => 'Bagaimana cara mendaftar untuk kegiatan ekstrakurikuler?',
                'answer' => 'Pilih kegiatan yang ingin Anda ikuti dari daftar kegiatan, kemudian klik tombol "Daftar" dan ikuti instruksi yang diberikan.'
            ],
            [
                'question' => 'Bagaimana cara melihat jadwal kegiatan?',
                'answer' => 'Klik menu "Jadwal Kegiatan" untuk melihat kalender lengkap dan jadwal pelaksanaan setiap kegiatan ekstrakurikuler.'
            ],
            [
                'question' => 'Bagaimana cara mengubah profil saya?',
                'answer' => 'Klik menu "Pengaturan Profil" untuk mengubah informasi pribadi, email, nomor telepon, atau password Anda.'
            ],
            [
                'question' => 'Bagaimana cara melihat laporan partisipasi saya?',
                'answer' => 'Klik menu "Laporan & Statistik" untuk melihat laporan lengkap tentang kehadiran dan partisipasi Anda dalam kegiatan ekstrakurikuler.'
            ],
        ];
        
        return view('help.index', compact('faqs'));
    }
}
