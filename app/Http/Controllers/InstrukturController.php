<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstrukturController extends Controller
{
    public function dashboard()
    {
        return view('instruktur.dashboard');
    }

    public function absen()
    {
        return view('instruktur.absen');
    }

    public function inputNilai()
    {
        return view('instruktur.input-nilai');
    }

    public function cetakNilaiPerEkskul()
    {
        return view('instruktur.cetak-nilai-ekskul');
    }

    public function lihatRegistrasiEkskul()
    {
        return view('instruktur.registrasi-ekskul');
    }

    public function setujuiEkskul()
    {
        return view('instruktur.setujui-ekskul');
    }
}
