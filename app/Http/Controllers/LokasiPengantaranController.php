<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Services\ProgresPengantaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LokasiPengantaranController extends Controller
{
    /** Jastiper mengirim koordinat; status ditentukan sepenuhnya oleh server. */
    public function simpan(Request $request, ProgresPengantaran $progres, int $id): JsonResponse
    {
        $data = $request->validate([
            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],
            'accuracy' => ['required', 'numeric', 'min:0', 'max:'.config('pengantaran.accuracy_maks')],
        ]);

        // Hanya pesanan pada postingan milik jastiper yang sedang login.
        $pesanan = Pesanan::whereHas('postinganJastip', fn ($query) => $query->where('user_id', $request->user()->id))
            ->findOrFail($id);

        $status = $progres->evaluasi($pesanan, (float) $data['lat'], (float) $data['lng']);

        return response()->json(['status' => $status]);
    }

    /** Pembeli membaca posisi terakhir jastiper untuk peta di halaman progres. */
    public function baca(Request $request, ProgresPengantaran $progres, int $id): JsonResponse
    {
        // Hanya pesanan milik pembeli yang sedang login.
        $pesanan = Pesanan::where('user_id', $request->user()->id)->findOrFail($id);
        $lokasi = $progres->lokasiTerakhir($pesanan->id);

        return response()->json([
            'ada' => $lokasi !== null,
            'lat' => $lokasi['lat'] ?? null,
            'lng' => $lokasi['lng'] ?? null,
            'waktu' => $lokasi['waktu'] ?? null,
        ]);
    }
}
