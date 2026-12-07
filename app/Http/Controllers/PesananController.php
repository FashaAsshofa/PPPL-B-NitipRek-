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
        // TODO: diisi lewat patch UC-06 (Aiman)
    }

    // ===== UC-06 (Aiman) =====
    public function store_pesanan(Request $request): RedirectResponse
    {
        // TODO: diisi lewat patch UC-06 (Aiman)
    }

    // ===== UC-06 (Aiman) =====
    private function validasiPesanan(Request $request): bool
    {
        // TODO: diisi lewat patch UC-06 (Aiman)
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
