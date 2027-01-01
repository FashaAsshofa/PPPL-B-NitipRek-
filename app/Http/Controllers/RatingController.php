<?php

namespace App\Http\Controllers;

use App\Models\ReviewJastiper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RatingController extends Controller
{
    // ===== UC-10 (Anggi) =====
    public function tampilPopupRating(Request $request): View|RedirectResponse
    {
        // 3.1.1: tampilPopupRating()
        // Popup rating berada di halaman progres pesanan yang sudah selesai.
        if ($request->filled('pesanan')) {
            return redirect()->route('pesanan.progres', (int) $request->query('pesanan'));
        }

        if ($request->filled('pesanan_id')) {
            $request->merge(['tahap' => 4]);

            $pesanan = $request->user()->pesanan()
                ->with(['postinganJastip.user', 'itemPesanan.itemJastip', 'alamatPengantaran', 'reviewJastiper'])
                ->find($request->integer('pesanan_id'));

            // 3.1.1.1: Load view popup_rating_jastip
            return view('pesanan.progres', ['pesanan' => $pesanan]);
        }

        return redirect()->route('pesanan.status', 'selesai');
    }

    // ===== UC-10 (Anggi) =====
    public function simpanRating(Request $request, int $id_pesanan): RedirectResponse
    {
        // 4.1.1: simpanRating(id_pesanan, rating)
        $dataRating = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        // Hanya pesanan milik pembeli yang sedang login.
        $pesanan = $request->user()->pesanan()->with('postinganJastip')->findOrFail($id_pesanan);

        // 4.1.1.1: Simpan rating ke review_jastiper
        ReviewJastiper::updateOrCreate(
            ['pesanan_id' => $pesanan->id],
            [
                'jastiper_id' => $pesanan->postinganJastip->user_id,
                'rating' => $dataRating['rating'],
                'tgl_review' => now(),
            ]
        );
        // 4.1.1.1.1: Rating tersimpan

        // 4.1.1.1.1.1: Load view progress_jastip (popup ditutup) - Load View di SD diubah menjadi redirect karena hanya menutup popup dan kembali ke halaman tersebut
        return redirect()->route('pesanan.progres', $pesanan->id);
    }
}
