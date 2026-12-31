<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Tambahan untuk UC-10 (Anggi - Melihat Status Pesanan): service geocode lokasi jastip.
 * Dibuat untuk mencari koordinat dari nama_lokasi bebas pada lokasi_postingan_jastip
 * lewat Nominatim saat jastiper mengirim GPS (pengecekan tahap 2). Hasilnya disimpan
 * di cache pengantaran:geokode:{md5(nama_lokasi)} agar tidak memanggil layanan berulang;
 * hasil gagal disimpan sebagai {"ada":false} selama 1 jam.
 */

/** Mencari koordinat lokasi jastip (nama tempat bebas) lewat Nominatim, hasilnya di-cache. */
class GeokodeLokasi
{
    /** @return array{lat: float, lng: float}|null */
    public function cari(string $nama_lokasi): ?array
    {
        $nama = trim($nama_lokasi);

        if ($nama === '' || ! config('pengantaran.geokode.aktif')) {
            return null;
        }

        $kunci = 'pengantaran:geokode:'.md5(mb_strtolower($nama));
        $tersimpan = Cache::get($kunci);

        if (is_array($tersimpan)) {
            return ($tersimpan['ada'] ?? false)
                ? ['lat' => (float) $tersimpan['lat'], 'lng' => (float) $tersimpan['lng']]
                : null;
        }

        $kueri = str_contains(mb_strtolower($nama), 'surabaya') ? $nama : $nama.', Surabaya, Indonesia';

        try {
            $respons = Http::timeout(3)
                ->withHeaders(['User-Agent' => config('pengantaran.geokode.user_agent')])
                ->get(config('pengantaran.geokode.url'), [
                    'q' => $kueri,
                    'format' => 'json',
                    'limit' => 1,
                ]);
        } catch (\Throwable) {
            // Gangguan jaringan: coba lagi pada sampel GPS berikutnya.
            return null;
        }

        $pertama = $respons->successful() ? ($respons->json()[0] ?? null) : null;

        if (! is_array($pertama) || ! isset($pertama['lat'], $pertama['lon'])) {
            Cache::put($kunci, ['ada' => false], now()->addHour());

            return null;
        }

        $hasil = ['lat' => (float) $pertama['lat'], 'lng' => (float) $pertama['lon']];
        Cache::put($kunci, ['ada' => true] + $hasil, now()->addYear());

        return $hasil;
    }
}
