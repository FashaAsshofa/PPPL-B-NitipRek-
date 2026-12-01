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
        $daftarJastip = PostinganJastip::with(['user', 'lokasiPostinganJastip', 'itemJastip'])
            ->latest()
            ->get();

        return view('pesen-jastip.timeline', ['daftarJastip' => $daftarJastip]);
    }

    // ===== UC-05 (Aiman) =====
    public function show_timeline(int $id): View
    {
        $jastip = PostinganJastip::with(['user', 'lokasiPostinganJastip', 'itemJastip'])->findOrFail($id);

        return view('pesen-jastip.detail-jastip', [
            'jastip' => $jastip,
            'itemJastipTersedia' => $jastip->itemJastip,
        ]);
    }

    // ===== UC-09 (Anggi) =====
    public function getJastipSaya(): View
    {
        // TODO: diisi lewat patch UC-09 (Anggi)
    }

    // ===== UC-12 (Anggi) =====
    public function getDetailJastip(int $id_jastip): View
    {
        // TODO: diisi lewat patch UC-12 (Anggi)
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
