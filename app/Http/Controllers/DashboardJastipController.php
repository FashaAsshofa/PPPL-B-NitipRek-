<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardJastipController extends Controller
{
    // ===== UC-08 (Aiman) =====
    public function index_pembeli(int $id): View
    {
        // TODO: diisi lewat patch UC-08 (Aiman)
    }

    // ===== UC-08 (Aiman) =====
    public function show_alamat(int $id): View
    {
        // TODO: diisi lewat patch UC-08 (Aiman)
    }

    // ===== UC-08 (Aiman) =====
    private function getTerverifikasiByPostingan(int $id_jastip): Collection
    {
        // TODO: diisi lewat patch UC-08 (Aiman)
    }
}
