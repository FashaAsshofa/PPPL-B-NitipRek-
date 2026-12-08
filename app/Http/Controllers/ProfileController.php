<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // ===== UC-03 (Fasha) =====
    public function edit(): View
    {
        $dataAkun = Auth::user();

        return view('akun.profil', ['user' => $dataAkun]);
    }

    // ===== UC-03 (Fasha) =====
    public function update(Request $request): RedirectResponse
    {
        // Pengguna hanya boleh mengubah akunnya sendiri (akun yang sedang login).
        $user = $request->user();

        $dataPerubahan = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'username' => ['sometimes', 'required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['sometimes', 'nullable', 'string', 'min:8'],
        ]);

        if (empty($dataPerubahan['password'])) {
            unset($dataPerubahan['password']);
        }

        $user->update($dataPerubahan);

        return redirect()->route('profil.edit')->with('status', 'Perubahan akun tersimpan.');
    }
}
