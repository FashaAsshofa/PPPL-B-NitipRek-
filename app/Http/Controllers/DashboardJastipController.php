<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardJastipController extends Controller
{
    // Catatan UC-10 (Anggi - Melihat Status Pesanan): method tandaiDiantar & tandaiSelesai
    // (ubah status manual) sudah dihapus; status kini otomatis dari GPS lewat ProgresPengantaran.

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

    // ===== UC-08 (Aiman) =====
    private function getTerverifikasiByPostingan(int $id_jastip): Collection
    {
        return Pesanan::with(['user', 'alamatPengantaran', 'itemPesanan.itemJastip'])
            ->where('postingan_jastip_id', $id_jastip)
            ->whereHas('pembayaran', fn ($query) => $query->where('status_verifikasi', 'terverifikasi'))
            ->get();
    }
}