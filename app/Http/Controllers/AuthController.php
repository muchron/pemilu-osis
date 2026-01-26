<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    const SISWA = 'siswa';
    const ADMIN = 'admin';


    public function login(Request $request)
    {
        return view('pages.siswa.login', [
            'title' => 'Login',
        ]);
    }

    public function loginSiswa(Request $request)
    {
        $request->validate([
            'nisn' => 'required|integer',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('nisn', 'password');

        if (Auth::guard(self::SISWA)->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('pemilihan.index');
        }

        return redirect()->back()->withErrors(['login_error' => 'NISN atau Password salah.']);
    }

    public function loginAdmin(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');
        if (Auth::guard(self::ADMIN)->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.index');
        }

        return redirect()->back()->withErrors(['login_error' => 'Username atau Password salah.']);
    }

    public function logout(Request $request)
    {

        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('siswa')->check()) {
            Auth::guard('siswa')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
    }
}
