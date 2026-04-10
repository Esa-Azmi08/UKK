<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'username.unique'    => 'Username sudah digunakan.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 6 karakter.',
        ]);

        $user = \App\Models\User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->username . '@perpustakaan.com',
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role'     => 'user',
        ]);

        \Illuminate\Support\Facades\Auth::login($user);

        return redirect()->route('siswa.peminjaman');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
            'role'     => 'required|in:admin,siswa',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Validate role matches selection
            $selectedRole = $request->role === 'admin' ? 'admin' : 'user';
            if ($user->role !== $selectedRole) {
                Auth::logout();
                return back()->with('error', 'Role tidak sesuai dengan akun ini.');
            }

            $request->session()->regenerate();

            if ($user->role === 'admin') {
                return redirect()->route('admin.buku');
            }

            return redirect()->route('siswa.peminjaman');
        }

        return back()->with('error', 'Username atau password salah.');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
