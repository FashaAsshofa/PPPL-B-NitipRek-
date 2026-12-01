<?php

namespace App\Http\Controllers;

use App\Models\TemplateJastip;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TemplateJastipController extends Controller
{
    // ===== UC-14 (Widda) =====
    public function index(): View
    {
        // TODO: diisi lewat patch UC-14 (Widda)
    }

    // ===== UC-14 (Widda) =====
    public function tampilkanFormTemplate(): View
    {
        // TODO: diisi lewat patch UC-14 (Widda)
    }

    // ===== UC-14 (Widda) =====
    public function validasiDataTemplate(Request $request): View
    {
        // TODO: diisi lewat patch UC-14 (Widda)
    }

    // ===== UC-14 (Widda) =====
    public function simpanTemplate(array $data_template, array $menu): bool
    {
        // TODO: diisi lewat patch UC-14 (Widda)
    }
}
