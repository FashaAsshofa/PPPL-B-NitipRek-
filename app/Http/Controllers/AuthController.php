<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    // ===== UC-01 (Fasha) =====
    public function showRegisterForm(): View
    {
        // TODO: diisi lewat patch UC-01 (Fasha)
    }

    // ===== UC-01 (Fasha) =====
    public function register(Request $request): RedirectResponse
    {
        // TODO: diisi lewat patch UC-01 (Fasha)
    }

    // ===== UC-02 (Fasha) =====
    public function showLoginForm(): View
    {
        // TODO: diisi lewat patch UC-02 (Fasha)
    }

    // ===== UC-02 (Fasha) =====
    public function login(Request $request): RedirectResponse
    {
        // TODO: diisi lewat patch UC-02 (Fasha)
    }

    // ===== UC-02 (Fasha) =====
    private function firstWhere(string $username, string $kredensial_username): ?User
    {
        // TODO: diisi lewat patch UC-02 (Fasha)
    }
}
