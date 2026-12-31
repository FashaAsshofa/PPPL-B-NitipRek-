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
        // Sequence "Melihat List Pembeli dan Alamat Pengantaran"
        // 1.1.1 index_pembeli(id)

        // Hanya jastip milik pengguna yang sedang login.
        $jastip = Auth::user()->postinganJastip()->findOrFail($id);

        // 1.1.1.1 Ambil data pesanan terverifikasi
        // 1.1.1.2 Ambil data nama pembeli (relasi 'user' ikut dimuat di query yang sama)
        $daftarPembeli = $this->getTerverifikasiByPostingan($jastip->id);

        // 1.1.1.3 Load view halaman_list_pembeli
        return view('dashboard-jastip.detail-jastip-pembeli', [
            'jastip' => $jastip,
            'daftarPembeli' => $daftarPembeli,
        ]);
    }

    // ===== UC-08 (Aiman) =====
    public function show_alamat(int $id): View
    {
        // Sequence "Melihat List Pembeli dan Alamat Pengantaran"
        // 2.1.1 show_alamat(id)

        // 2.1.1.1 Ambil data alamat pengantaran (relasi 'alamatPengantaran')
        // 2.1.1.2 Ambil rincian item pesanan (relasi 'itemPesanan.itemJastip')
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::with(['user', 'alamatPengantaran', 'itemPesanan.itemJastip'])
            ->whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id);

        // 2.1.1.3 Load view pop_up_alamat_pengantaran
        // Daftar pembeli ikut dikirim agar tetap tampil di belakang popup.
        $jastip = $pesanan->postinganJastip;

        return view('dashboard-jastip.popup-alamat-pembeli-detail-pesanan', [
            'jastip' => $jastip,
            'daftarPembeli' => $this->getTerverifikasiByPostingan($jastip->id),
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