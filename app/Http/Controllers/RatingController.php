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
        // Popup rating berada di halaman progres pesanan yang sudah selesai.
        if ($request->filled('pesanan')) {
            return redirect()->route('pesanan.progres', (int) $request->query('pesanan'));
        }

        if ($request->filled('pesanan_id')) {
            $request->merge(['tahap' => 4]);

            $pesanan = $request->user()->pesanan()
                ->with(['postinganJastip.user', 'itemPesanan.itemJastip', 'alamatPengantaran', 'reviewJastiper'])
                ->find($request->integer('pesanan_id'));

            return view('pesanan.progres', ['pesanan' => $pesanan]);
        }

        return redirect()->route('pesanan.status', 'selesai');
    }

    // ===== UC-10 (Anggi) =====
    public function simpanRating(Request $request, int $id_pesanan): RedirectResponse
    {
        $dataRating = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
        ]);

        // Hanya pesanan milik pembeli yang sedang login.
        $pesanan = $request->user()->pesanan()->with('postinganJastip')->findOrFail($id_pesanan);

        abort_unless($pesanan->status === 'selesai', 403, 'Rating hanya untuk pesanan yang sudah selesai.');
        abort_if($pesanan->reviewJastiper()->exists(), 403, 'Penilaian sudah diberikan dan tidak bisa diubah.');

        ReviewJastiper::updateOrCreate(
            ['pesanan_id' => $pesanan->id],
            [
                'jastiper_id' => $pesanan->postinganJastip->user_id,
                'rating' => $dataRating['rating'],
                'tgl_review' => now(),
            ]
        );

        return redirect()->route('pesanan.progres', $pesanan->id)
            ->with('status', 'Rating berhasil disimpan.')
            ->with('ok', 'Terima kasih atas penilaiannya.')
            ->with('tahap', 4);
    }
}
