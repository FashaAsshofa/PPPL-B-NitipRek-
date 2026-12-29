<?php

namespace App\Services;

use App\Models\AlamatPengantaran;
use Illuminate\Support\Facades\Http;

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
