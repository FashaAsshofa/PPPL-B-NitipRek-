<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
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
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $dataPendaftaran['name'] = $dataPendaftaran['username'];

        // Password otomatis di-hash oleh cast 'hashed' pada Model User.
        $akunBaru = User::create($dataPendaftaran);

        Auth::login($akunBaru);
        $request->session()->regenerate();

        return redirect()->route('timeline.index');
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

        if (! Auth::attempt($kredensial)) {
            throw ValidationException::withMessages([
                'username' => 'Username atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('timeline.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('register');
    }
}
