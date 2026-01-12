<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function manageUsers()
    {
        // Tampilkan hanya siswa
        $students = User::where('role', 'siswa')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.users', compact('students'));
    }

    public function manageEkskul()
    {
        return view('admin.ekskul');
    }

    public function manageAbsen()
    {
        return view('admin.manage-absen');
    }

    public function manageNilai()
    {
        return view('admin.nilai');
    }

    public function reports()
    {
        return view('admin.reports');
    }

    public function storeSiswa(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'unique:users'],
            'nis' => ['required', 'string', 'unique:users', 'max:20'],
            'password' => ['required', 'min:8'],
            'class' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:100'],
        ]);

        User::create([
            'name' => 'Siswa ' . $validated['nis'], // Default name
            'email' => $validated['email'],
            'nis' => $validated['nis'],
            'class' => $validated['class'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'siswa',
        ]);

        return redirect()->route('dashboard')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function updateSiswa(Request $request, User $user)
    {
        if ($user->role !== 'siswa') {
            abort(404);
        }

        $validated = $request->validate([
            'nis' => ['required', 'string', 'unique:users,nis,' . $user->id, 'max:20'],
            'class' => ['nullable', 'string', 'max:50'],
            'jurusan' => ['nullable', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $data = [
            'name' => $validated['name'],
            'nis' => $validated['nis'],
            'class' => $validated['class'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
        ];

        $user->update($data);

        return back()->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroySiswa(User $user)
    {
        if ($user->role !== 'siswa') {
            abort(404);
        }

        $user->delete();

        return back()->with('success', 'Siswa berhasil dihapus.');
    }
}
