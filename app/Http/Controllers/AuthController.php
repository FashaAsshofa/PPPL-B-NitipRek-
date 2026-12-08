<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    // ===== UC-01 (Fasha) =====
    public function showRegisterForm(): View
    {
        return view('akun.daftar');
    }

    // ===== UC-01 (Fasha) =====
    public function register(Request $request): RedirectResponse
    {
        $dataPendaftaran = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        // Password otomatis di-hash oleh cast 'hashed' pada Model User.
        $akunBaru = User::create($dataPendaftaran);

        Auth::login($akunBaru);
        $request->session()->regenerate();

        return redirect('/timeline');
    }

    // ===== UC-02 (Fasha) =====
    public function showLoginForm(): View
    {
        return view('akun.login');
    }

    // ===== UC-02 (Fasha) =====
    public function login(Request $request): RedirectResponse
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $dataAkun = $this->firstWhere('username', $kredensial['username']);

        if ($dataAkun === null || ! Hash::check($kredensial['password'], $dataAkun->password)) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->withInput($request->only('username'));
        }

        Auth::login($dataAkun);
        $request->session()->regenerate();

        return redirect('/timeline');
    }

    // ===== UC-02 (Fasha) =====
    private function firstWhere(string $username, string $kredensial_username): ?User
    {
        return User::where($username, $kredensial_username)->first();
    }
}