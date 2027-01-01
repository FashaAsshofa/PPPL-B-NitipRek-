<?php

namespace App\Services;

use App\Models\AlamatPengantaran;
use Illuminate\Support\Facades\Http;

/**
 * Tambahan untuk UC-10 (Anggi - Melihat Status Pesanan): service geocode alamat pengantaran.
 * Dibuat untuk mengisi kolom latitude/longitude pada alamat_pengantaran dari teks
 * detail_alamat memakai Nominatim saat pesanan baru dibuat (dipanggil sekali di
 * PesananController::store_pesanan). Koordinat tujuan yang tersimpan permanen ini
 * dipakai untuk perhitungan jarak GPS (tahap 3 dan 4) serta pin tujuan di peta live.
 */

/** Mengisi latitude/longitude alamat pengantaran dari teks detail_alamat. */
class GeokodeAlamat
{
    public function isi(AlamatPengantaran $alamat): bool
    {
        if (! config('pengantaran.geokode.aktif')) {
            return false;
        }

        if ($alamat->punyaKoordinat()) {
            return true;
        }

        $respons = Http::timeout(3)
            ->withHeaders(['User-Agent' => config('pengantaran.geokode.user_agent')])
            ->get(config('pengantaran.geokode.url'), [
                'q' => $alamat->detail_alamat.', Surabaya, Indonesia',
                'format' => 'json',
                'limit' => 1,
            ]);

        if (! $respons->successful()) {
            return false;
        }

        $pertama = $respons->json()[0] ?? null;

        if (! is_array($pertama) || ! isset($pertama['lat'], $pertama['lon'])) {
            return false;
        }

        $alamat->update([
            'latitude' => (float) $pertama['lat'],
            'longitude' => (float) $pertama['lon'],
        ]);

        return true;
    }
}
