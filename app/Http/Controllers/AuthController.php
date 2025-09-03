<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string',
            'password' => 'required|string',
            'role' => 'required|string|in:admin,pelanggan',
        ]);

        // Cari user berdasarkan name dan role
        $user = User::where('name', $request->name)
                    ->where('role', $request->role)
                    ->first();

        if ($user && \Hash::check($request->password, $user->password)) {
            // Login pakai Laravel Auth
            Auth::login($user);

            // Redirect berdasarkan role
            if ($user->role == 'admin') {
                return redirect('/dashboard');
            } else {
                return redirect('/dashboard'); // atau halaman khusus pelanggan kalau ada
            }
        }

        // Gagal login
        return back()->withErrors(['message' => 'Nama, password, atau peran salah'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login');
    }

    // ✅ TAMBAHKAN: Tampilkan form register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // ✅ TAMBAHKAN: Proses register
    public function register(Request $request)
    {
        // Validasi data
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'no_hp'    => 'required|string|max:15',
            'password' => 'required|string|min:6',
        ]);

        // Simpan user baru
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'no_hp'    => $request->no_hp,
            'password' => Hash::make($request->password),
            'role'     => 'pelanggan', // default role
        ]);

        // Login otomatis (optional)
        Auth::login($user);

        return redirect('/dashboard');
    }
}
