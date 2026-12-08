<?php

namespace App\Http\Controllers;

use App\Models\ReviewJastiper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    // ===== UC-10 (Anggi) =====
    public function tampilPopupRating(): RedirectResponse
    {
        // Popup rating ada di halaman progres pesanan yang sudah selesai.
        return redirect('/pesanan');
    }

    // ===== UC-10 (Anggi) =====
    public function simpanRating(Request $request, int $id_pesanan): RedirectResponse
    {
        $dataRating = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        // Hanya pesanan milik pembeli yang sedang login.
        $pesanan = $request->user()->pesanan()->with('postinganJastip')->findOrFail($id_pesanan);

        ReviewJastiper::updateOrCreate(
            ['pesanan_id' => $pesanan->id],
            [
                'jastiper_id' => $pesanan->postinganJastip->user_id,
                'rating' => $dataRating['rating'],
                'tgl_review' => now(),
            ]
        );

        return redirect()->route('pesanan.progres', $pesanan->id)->with('ok', 'Terima kasih atas penilaiannya.');
    }
}