<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaController extends Controller
{
    public function dashboard()
    {
        return view('siswa.dashboard');
    }

    public function lihatAbsen()
    {
        return view('siswa.absen');
    }

    public function lihatNilai()
    {
        return view('siswa.nilai');
    }

    public function cetakNilai()
    {
        return view('siswa.cetak-nilai');
    }

    public function daftarEkskul()
    {
        return view('siswa.ekskul');
    }
}
