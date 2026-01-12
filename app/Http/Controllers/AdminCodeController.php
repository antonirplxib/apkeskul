<?php

namespace App\Http\Controllers;

use App\Models\AdminCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminCodeController extends Controller
{
    /**
     * Tampilkan halaman manage admin codes
     */
    public function index()
    {
        // Hanya admin yang bisa akses
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengakses halaman ini.');
        }

        $codes = AdminCode::orderBy('created_at', 'desc')->paginate(10);
        
        return view('admin.codes.index', compact('codes'));
    }

    /**
     * Generate kode baru
     */
    public function generate(Request $request)
    {
        // Hanya admin yang bisa generate
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat generate kode.');
        }

        $request->validate([
            'expires_in' => ['required', 'in:1_hour,6_hours,24_hours,7_days,30_days'],
        ]);

        // Tentukan waktu expiry
        $expiresIn = match($request->expires_in) {
            '1_hour' => 1,
            '6_hours' => 6,
            '24_hours' => 24,
            '7_days' => 24 * 7,
            '30_days' => 24 * 30,
        };

        // Generate kode
        $code = AdminCode::generateCode();
        $expiresAt = now()->addHours($expiresIn);

        AdminCode::create([
            'code' => $code,
            'created_by' => Auth::id(),
            'expires_at' => $expiresAt,
        ]);

        return back()->with('success', "Kode admin berhasil dibuat: <strong>$code</strong>");
    }

    /**
     * Hapus kode
     */
    public function destroy($id)
    {
        // Hanya admin yang bisa hapus
        if (Auth::user()?->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat menghapus kode.');
        }

        $code = AdminCode::findOrFail($id);
        $code->delete();

        return back()->with('success', 'Kode berhasil dihapus.');
    }
}
