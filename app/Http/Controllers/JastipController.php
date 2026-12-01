<?php

namespace App\Http\Controllers;

use App\Models\PostinganJastip;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class JastipController extends Controller
{
    // ===== UC-04 (Fasha) =====
    public function index(): View
    {
        // TODO: diisi lewat patch UC-04 (Fasha)
    }

    // ===== UC-05 (Aiman) =====
    public function index_timeline(): View
    {
        // TODO: diisi lewat patch UC-05 (Aiman)
    }

    // ===== UC-05 (Aiman) =====
    public function show_timeline(int $id): View
    {
        // TODO: diisi lewat patch UC-05 (Aiman)
    }

    // ===== UC-09 (Anggi) =====
    public function getJastipSaya(): View
    {
        $daftarJastip = Auth::user()->postinganJastip()
            ->with('lokasiPostinganJastip')
            ->latest()
            ->get();

        return view('dashboard-jastip.dashboard-jastip', ['daftarJastip' => $daftarJastip]);
    }

    // ===== UC-12 (Anggi) =====
    public function getDetailJastip(int $id_jastip): View
    {
        // Hanya jastip milik pengguna yang sedang login.
        $jastip = Auth::user()->postinganJastip()
            ->with(['user', 'lokasiPostinganJastip', 'itemJastip'])
            ->findOrFail($id_jastip);

        return view('dashboard-jastip.detail-jastip', [
            'jastip' => $jastip,
            'daftarItem' => $jastip->itemJastip,
        ]);
    }

    // ===== UC-15 (Widda) =====
    public function bukaFormBuatTitipan(): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function terapkanTemplateJastip(int $id_template): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function tambahMenuJastip(Request $request): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function validasiDataPostingan(Request $request): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function tampilkanMetodePembayaran(): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function unggahQris(Request $request): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function tambahBankEwallet(Request $request): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function validasiMetodePembayaran(): View
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }

    // ===== UC-15 (Widda) =====
    public function simpanPostinganJastip(array $data_postingan, array $menu, array $list_metode): int
    {
        // TODO: diisi lewat patch UC-15 (Widda)
    }
}
