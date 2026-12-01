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
        // TODO: diisi lewat patch UC-16 (Widda)
    }

    // ===== UC-16 (Widda) =====
    public function hubungiPembeli(int $id_pembeli): View
    {
        // TODO: diisi lewat patch UC-16 (Widda)
    }

    // ===== UC-16 (Widda) =====
    public function verifikasiPembayaran(int $id_pesanan): View
    {
        // TODO: diisi lewat patch UC-16 (Widda)
    }

    // ===== UC-16 (Widda) =====
    private function ubahStatusPesanan(int $id_pesanan): int
    {
        // TODO: diisi lewat patch UC-16 (Widda)
    }

    // ===== UC-16 (Widda) =====
    private function kirimNotifikasiKeBuyer(int $id_pembeli): bool
    {
        // TODO: diisi lewat patch UC-16 (Widda)
    }
}
