<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardJastipController extends Controller
{
    // ===== UC-08 (Aiman) =====
    public function index_pembeli(int $id): View
    {
        // Hanya jastip milik pengguna yang sedang login.
        $jastip = Auth::user()->postinganJastip()->findOrFail($id);

        $daftarPembeli = $this->getTerverifikasiByPostingan($jastip->id);

        return view('dashboard-jastip.detail-jastip-pembeli', [
            'jastip' => $jastip,
            'daftarPembeli' => $daftarPembeli,
        ]);
    }

    // ===== UC-08 (Aiman) =====
    public function show_alamat(int $id): View
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::with(['user', 'alamatPengantaran', 'itemPesanan.itemJastip'])
            ->whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id);

        return view('dashboard-jastip.popup-alamat-pembeli-detail-pesanan', [
            'pesanan' => $pesanan,
            'alamatPengantaran' => $pesanan->alamatPengantaran,
            'itemPesanan' => $pesanan->itemPesanan,
        ]);
    }

    // ===== Tambahan: jastiper mulai mengantar pesanan =====
    public function tandaiDiantar(int $id): RedirectResponse
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id);

        abort_unless($pesanan->status === 'diproses', 403, 'Hanya pesanan yang sedang diproses yang bisa mulai diantar.');

        $pesanan->update(['status' => 'diantar']);

        return back()->with('ok', 'Pesanan mulai diantar.');
    }

    // ===== Tambahan: jastiper menandai pesanan selesai =====
    public function tandaiSelesai(int $id): RedirectResponse
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id);

        abort_unless($pesanan->status === 'diantar', 403, 'Hanya pesanan yang sedang diantar yang bisa diselesaikan.');

        $pesanan->update(['status' => 'selesai']);

        Notifikasi::create([
            'user_id' => $pesanan->user_id,
            'pesanan_id' => $pesanan->id,
            'judul' => 'Status Pesanan',
            'pesan' => 'Pesananmu sudah selesai. Jangan lupa beri penilaian ya!',
            'tipe' => 'status_pesanan',
            'is_read' => false,
        ]);

        return back()->with('ok', 'Pesanan ditandai selesai.');
    }

    // ===== UC-08 (Aiman) =====
    private function getTerverifikasiByPostingan(int $id_jastip): Collection
    {
        return Pesanan::with(['user', 'alamatPengantaran', 'itemPesanan.itemJastip'])
            ->where('postingan_jastip_id', $id_jastip)
            ->whereHas('pembayaran', fn ($query) => $query->where('status_verifikasi', 'terverifikasi'))
            ->get();
    }
}