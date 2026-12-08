<?php

namespace App\Http\Controllers;

use App\Models\PostinganJastip;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
            'alamat' => Auth::user()->alamatPengantaran()->latest('id')->first(),
        ]);
    }

    // ===== UC-06 (Aiman) =====
    public function store_pesanan(Request $request): RedirectResponse
    {
        // Buang item berjumlah 0, lalu pakai catatan umum untuk semua item yang dipesan.
        $items = collect($request->input('items', []))
            ->filter(fn ($r) => (int) ($r['jumlah'] ?? 0) > 0)
            ->map(fn ($r) => array_merge($r, ['catatan' => $request->input('catatan_umum')]))
            ->values()->all();
        $request->merge(['items' => $items]);

        $request->validate([
            'postingan_jastip_id' => ['required', 'integer', 'exists:postingan_jastip,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.item_jastip_id' => ['required', 'integer', 'exists:item_jastip,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
            'items.*.catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'items.required' => 'Pilih minimal satu item.',
            'items.min' => 'Pilih minimal satu item.',
        ]);

        $user = $request->user();
        $postingan = PostinganJastip::findOrFail($request->input('postingan_jastip_id'));

        // Alamat pengantaran: alamat terbaru milik pembeli.
        $alamat = $user->alamatPengantaran()->latest('id')->first();
        if (! $alamat) {
            return back()->withInput()->with('error', 'Tambahkan alamat pengantaran dulu.');
        }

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

    // ===== UC-10 (Anggi) =====
    public function getStatusProgress(int $id_pesanan): View
    {
        // Hanya pesanan milik pembeli yang sedang login.
        $pesanan = Auth::user()->pesanan()
            ->with(['postinganJastip.user', 'itemPesanan.itemJastip', 'alamatPengantaran', 'reviewJastiper'])
            ->findOrFail($id_pesanan);

        return view('pesanan.progres', ['pesanan' => $pesanan]);
    }

    // ===== UC-11 (Anggi) =====
    public function getCalonPembeli(int $id_jastip): View
    {
        // Hanya jastip milik pengguna yang sedang login.
        $jastip = Auth::user()->postinganJastip()->findOrFail($id_jastip);

        $daftarPesanan = $jastip->pesanan()
            ->with(['user', 'pembayaran', 'itemPesanan.itemJastip'])
            ->latest()
            ->get();

        return view('dashboard-jastip.detail-jastip-calon-pembeli', [
            'jastip' => $jastip,
            'daftarPesanan' => $daftarPesanan,
        ]);
    }

    // ===== UC-13 (Widda) =====
    public function index(): View
    {
        $daftarPesanan = Auth::user()->pesanan()
            ->with(['postinganJastip.user', 'itemPesanan.itemJastip'])
            ->latest('tgl_pesan')
            ->get();

        return view('pesanan.riwayat', ['daftarPesanan' => $daftarPesanan]);
    }

    // ===== UC-13 (Widda) =====
    public function filterPesananPerStatus(string $status): View
    {
        // Tab di UI: belum, proses, selesai, batal. Nilai di database: menunggu, diproses, selesai, batal.
        $statusDatabase = ['belum' => 'menunggu', 'proses' => 'diproses'][$status] ?? $status;

        $daftarPesanan = Auth::user()->pesanan()
            ->where('status', $statusDatabase)
            ->with(['postinganJastip.user', 'itemPesanan.itemJastip'])
            ->latest('tgl_pesan')
            ->get();

        return view('pesanan.riwayat', ['daftarPesanan' => $daftarPesanan, 'status' => $status]);
    }
}