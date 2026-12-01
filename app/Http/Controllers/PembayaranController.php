<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    // ===== UC-07 (Aiman) =====
    public function show_detail_pembayaran(int $id): View
    {
        // TODO: diisi lewat patch UC-07 (Aiman)
    }

    // ===== UC-07 (Aiman) =====
    public function show_pilih_foto(int $id): View
    {
        // TODO: diisi lewat patch UC-07 (Aiman)
    }

    // ===== UC-07 (Aiman) =====
    public function store_pembayaran(Request $request, int $id): RedirectResponse
    {
        // TODO: diisi lewat patch UC-07 (Aiman)
    }

    // ===== UC-07 (Aiman) =====
    private function validasiFoto(?UploadedFile $file): bool
    {
        // TODO: diisi lewat patch UC-07 (Aiman)
    }

    // ===== UC-16 (Widda) =====
    public function bukaBuktiPembayaran(int $id_pesanan): View
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::with(['user', 'pembayaran.metodePembayaran'])
            ->whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pesanan);

        $dataBuktiPembayaran = $pesanan->pembayaran()->latest('id')->first();

        return view('dashboard-jastip.popup-pembayaran-detail-pesanan', [
            'pesanan' => $pesanan,
            'dataBuktiPembayaran' => $dataBuktiPembayaran,
        ]);
    }

    // ===== UC-16 (Widda) =====
    public function hubungiPembeli(int $id_pembeli): View
    {
        $pembeli = User::findOrFail($id_pembeli);

        return view('dashboard-jastip.chat-inside-pov-seller', ['pembeli' => $pembeli]);
    }

    // ===== UC-16 (Widda) =====
    public function verifikasiPembayaran(int $id_pesanan): View
    {
        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::whereHas('postinganJastip', fn ($query) => $query->where('user_id', Auth::id()))
            ->findOrFail($id_pesanan);

        DB::transaction(function () use ($pesanan) {
            $pesanan->pembayaran()->update(['status_verifikasi' => 'terverifikasi']);

            $id_pembeli = $this->ubahStatusPesanan($pesanan->id);

            $this->kirimNotifikasiKeBuyer($id_pembeli);
        });

        $jastip = $pesanan->postinganJastip;

        $daftarPembeli = Pesanan::with(['user', 'itemPesanan.itemJastip'])
            ->where('postingan_jastip_id', $jastip->id)
            ->whereHas('pembayaran', fn ($query) => $query->where('status_verifikasi', 'terverifikasi'))
            ->get();

        return view('dashboard-jastip.detail-jastip-pembeli', [
            'jastip' => $jastip,
            'daftarPembeli' => $daftarPembeli,
        ]);
    }

    // ===== UC-16 (Widda) =====
    private function ubahStatusPesanan(int $id_pesanan): int
    {
        $pesanan = Pesanan::findOrFail($id_pesanan);
        $pesanan->update(['status' => 'diproses']);

        return $pesanan->user_id;
    }

    // ===== UC-16 (Widda) =====
    private function kirimNotifikasiKeBuyer(int $id_pembeli): bool
    {
        Notifikasi::create([
            'user_id' => $id_pembeli,
            'judul' => 'Status Pesanan',
            'pesan' => 'Pembayaran diverifikasi.',
            'tipe' => 'status_pesanan',
            'is_read' => false,
        ]);

        return true;
    }
}
