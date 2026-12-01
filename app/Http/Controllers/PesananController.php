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
