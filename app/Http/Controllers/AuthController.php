<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AdminCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function login()
    {
        return view('auth.login');
    }

    /**
     * Proses login (POST)
     */
    public function loginStore(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'login_role' => ['nullable', 'string', 'in:murid,guru_ekstrakurikuler,admin'],
            'nis' => ['nullable', 'string'],
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $user = Auth::user();
            $loginRole = $credentials['login_role'] ?? null;

            // Cek apakah role user sesuai dengan role yang dipilih saat login
            if ($loginRole && $user->role !== $loginRole) {
                Auth::logout();
                return back()->withErrors([
                    'email' => "Akun ini tidak terdaftar sebagai {$loginRole}. Anda adalah {$user->role}.",
                ])->onlyInput('email', 'login_role', 'nis');
            }

            // Validasi NIS jika login sebagai Murid
            if ($loginRole === 'murid' && ($credentials['nis'] ?? null)) {
                if ($user->nis !== $credentials['nis']) {
                    Auth::logout();
                    return back()->withErrors([
                        'email' => 'NIS tidak sesuai dengan data registrasi Anda.',
                    ])->onlyInput('email', 'login_role', 'nis');
                }
            }

            $request->session()->regenerate();
            if ($user->role === 'admin') {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang, Admin!');
            }

            return redirect()->intended(route('dashboard'))->with('success', 'Selamat datang!');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email', 'login_role', 'nis', 'nip');
    }

    /**
     * Tampilkan form register
     */
    public function register()
    {
        return view('auth.register');
    }

    /**
     * Proses register
     */
    public function registerStore(Request $request)
    {
        // Validasi umum
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            // Hanya guru ekstrakurikuler atau admin yang boleh daftar di halaman ini
            'role' => ['required', 'in:guru_ekstrakurikuler,admin'],
        ]);

        // Tidak ada field tambahan khusus saat ini; admin dapat daftar tanpa kode

        // Buat user
        $userData = [
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
        ];

        // Tambah data spesifik role
        // Tidak ada field tambahan untuk guru saat ini

        $user = User::create($userData);
        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang!');
    }

    /**
     * Logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Anda telah logout.');
    }

    /**
     * Tampilkan form register admin
     */
    public function registerAdmin()
    {
        return view('auth.register-admin');
    }

    /**
     * Proses register admin
     */
    public function registerAdminStore(Request $request)
    {
        // Validasi admin secret code
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users'],
            'password' => ['required', 'min:8', 'confirmed'],
            'phone' => ['nullable', 'string', 'max:20'],
            'admin_code' => ['required', 'string'],
        ]);

        // Check if first admin is being created
        $adminCount = User::where('role', 'admin')->count();
        
        if ($adminCount === 0) {
            // Allow first admin with default code from .env
            $adminSecretCode = env('ADMIN_SECRET_CODE', 'admin123eskul');
            
            if ($validated['admin_code'] !== $adminSecretCode) {
                return back()->withErrors([
                    'admin_code' => 'Kode admin pertama tidak sesuai. Hubungi administrator sistem.',
                ])->onlyInput('email', 'first_name', 'last_name', 'phone');
            }
        } else {
            // Subsequent admins must use generated codes
            $adminCode = AdminCode::where('code', strtoupper($validated['admin_code']))->first();
            
            if (!$adminCode || !$adminCode->isValid()) {
                return back()->withErrors([
                    'admin_code' => 'Kode admin tidak valid atau sudah kadaluarsa. Hubungi administrator untuk mendapatkan kode baru.',
                ])->onlyInput('email', 'first_name', 'last_name', 'phone');
            }
            
            // Mark code as used
            $adminCode->markAsUsed($validated['email']);
        }

        // Create admin user
        $user = User::create([
            'name' => $validated['first_name'] . ' ' . $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'role' => 'admin',
        ]);

        Auth::login($user);

        return redirect()->route('admin.dashboard')->with('success', 'Pendaftaran Admin berhasil! Selamat datang!');
    }
}
