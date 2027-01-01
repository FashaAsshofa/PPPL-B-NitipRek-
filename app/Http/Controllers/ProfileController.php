<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Logout dulu agar SessionGuard tidak menyimpan ulang remember_token ke user yang baru dihapus.
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        DB::transaction(function () use ($user) {
            $postinganIds = $user->postinganJastip()->pluck('id');
            $metodeIds = DB::table('metode_pembayaran')
                ->whereIn('postingan_jastip_id', $postinganIds)
                ->pluck('id');

            $pesananIds = DB::table('pesanan')
                ->where('user_id', $user->id)
                ->orWhereIn('postingan_jastip_id', $postinganIds)
                ->pluck('id');

            // Hapus pembayaran & pesanan lebih dulu karena ada FK restrictOnDelete.
            DB::table('pembayaran')
                ->whereIn('pesanan_id', $pesananIds)
                ->orWhereIn('metode_pembayaran_id', $metodeIds)
                ->delete();

            DB::table('pesanan')->whereIn('id', $pesananIds)->delete();

            $user->delete();
        });

        return redirect()->route('register');
    }
}
