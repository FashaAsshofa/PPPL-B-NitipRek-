<?php

namespace App\Http\Controllers;

use App\Models\PostinganJastip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PesananController extends Controller
{
    // ===== UC-06 (Aiman) =====
    public function show_kustomisasi(int $id): View
    {
        $jastip = PostinganJastip::with('itemJastip')->findOrFail($id);

        return view('pesen-jastip.popup-titip-sekarang', [
            'jastip' => $jastip,
            'itemJastipTersedia' => $jastip->itemJastip,
        ]);
    }

    // ===== UC-06 (Aiman) =====
    public function store_pesanan(Request $request): RedirectResponse
    {
        if (! $this->validasiPesanan($request)) {
            return back()->withInput();
        }

        $user = $request->user();
        $postingan = PostinganJastip::findOrFail($request->input('postingan_jastip_id'));

        // Alamat pengantaran: alamat terbaru milik pembeli (data yang sudah ada di alamat_pengantaran).
        $alamat = $user->alamatPengantaran()->latest('id')->firstOrFail();

        $pesanan = DB::transaction(function () use ($request, $user, $postingan, $alamat) {
            $total = (float) $postingan->biaya_jasa;
            $baris = [];

            foreach ($request->input('items') as $input) {
                // Item harus milik postingan yang dipesan.
                $item = $postingan->itemJastip()->findOrFail($input['item_jastip_id']);
                $jumlah = (int) $input['jumlah'];
                $subtotal = (float) $item->harga * $jumlah;
                $total += $subtotal;

                $baris[] = [
                    'item_jastip_id' => $item->id,
                    'jumlah' => $jumlah,
                    'catatan' => $input['catatan'] ?? null,
                    'subtotal' => $subtotal,
                ];
            }

            $pesanan = $user->pesanan()->create([
                'postingan_jastip_id' => $postingan->id,
                'alamat_pengantaran_id' => $alamat->id,
                'status' => 'menunggu',
                'total_bayar' => $total,
                'tgl_pesan' => now(),
            ]);

            $pesanan->itemPesanan()->createMany($baris);

            return $pesanan;
        });

        return redirect()->route('pembayaran.show', $pesanan->id);
    }

    // ===== UC-06 (Aiman) =====
    private function validasiPesanan(Request $request): bool
    {
        return Validator::make($request->all(), [
            'postingan_jastip_id' => ['required', 'integer', 'exists:postingan_jastip,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_jastip_id' => ['required', 'integer', 'exists:item_jastip,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.catatan' => ['nullable', 'string', 'max:255'],
        ])->passes();
    }

    // ===== UC-10 (Anggi) =====
    public function getStatusProgress(int $id_pesanan): View
    {
        // TODO: diisi lewat patch UC-10 (Anggi)
    }

    // ===== UC-11 (Anggi) =====
    public function getCalonPembeli(int $id_jastip): View
    {
        // TODO: diisi lewat patch UC-11 (Anggi)
    }

    // ===== UC-13 (Widda) =====
    public function index(): View
    {
        // TODO: diisi lewat patch UC-13 (Widda)
    }

    // ===== UC-13 (Widda) =====
    public function filterPesananPerStatus(string $status): View
    {
        // TODO: diisi lewat patch UC-13 (Widda)
    }
}
