<?php

namespace App\Http\Controllers;

use App\Models\ReviewJastiper;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingController extends Controller
{
    // ===== UC-10 (Anggi) =====
    public function tampilPopupRating(): View
    {
        // Popup rating berada di halaman progres pada tahap 4 (jastiper telah sampai).
        request()->merge(['tahap' => 4]);

        return view('pesanan.progres');
    }

    // ===== UC-10 (Anggi) =====
    public function simpanRating(Request $request, int $id_pesanan): View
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

        $request->merge(['tahap' => 4]);

        return view('pesanan.progres', ['pesanan' => $pesanan]);
    }
}
