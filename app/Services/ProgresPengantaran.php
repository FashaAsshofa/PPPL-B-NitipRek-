<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;


/**
 * Tambahan untuk UC-10 (Anggi - Melihat Status Pesanan): service logika progres pengantaran otomatis.
 * Dibuat agar aturan perubahan status tidak tersebar di controller/view:
 * - menghitung jarak Haversine GPS jastiper ke alamat tujuan dan lokasi jastip;
 * - menaikkan status hanya maju: diproses -> diantar -> selesai (batal tidak disentuh);
 * - menandai tahap 2 "Jastiper berada di lokasi" di cache saat GPS <= radius lokasi jastip;
 * - mensyaratkan 3 sampel berturut-turut di dalam radius selesai sebelum status selesai;
 * - membuat notifikasi saat pesanan selesai;
 * - menyimpan dan membaca posisi terakhir jastiper untuk peta live pembeli.
 */

/**
 * Memutuskan transisi status pengantaran dari koordinat yang dikirim jastiper.
 * Status hanya maju: diproses -> diantar -> selesai; batal tidak pernah disentuh.
 */
class ProgresPengantaran
{
    /** Jarak Haversine dua titik (lat, lng) dalam meter. */
    public function jarak(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $radiusBumi = 6371000.0;
        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLng = deg2rad($lng2 - $lng1);
        $a = sin($deltaLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($deltaLng / 2) ** 2;

        return $radiusBumi * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /** Evaluasi satu sampel koordinat; mengembalikan status terbaru pesanan. */
    public function evaluasi(Pesanan $pesanan, float $lat, float $lng): string
    {
        if (! in_array($pesanan->status, ['diproses', 'diantar'], true)) {
            return $pesanan->status;
        }

        $this->simpanLokasiTerakhir($pesanan->id, $lat, $lng);
        $this->catatKehadiranDiLokasi($pesanan, $lat, $lng);

        $alamat = $pesanan->alamatPengantaran;
        if (! $alamat || ! $alamat->punyaKoordinat()) {
            return $pesanan->status;
        }

        $jarak = $this->jarak($lat, $lng, (float) $alamat->latitude, (float) $alamat->longitude);

        if ($pesanan->status === 'diproses') {
            return $jarak <= config('pengantaran.radius_diantar')
                ? $this->ubahStatus($pesanan, 'diantar')
                : 'diproses';
        }

        if ($jarak > config('pengantaran.radius_selesai')) {
            Cache::forget($this->kunciDebounce($pesanan->id));

            return 'diantar';
        }

        $kunci = $this->kunciDebounce($pesanan->id);
        $sampel = Cache::get($kunci);
        $sekarang = now()->timestamp;
        $berturut = is_array($sampel)
            && $sekarang - (int) ($sampel['waktu'] ?? 0) <= config('pengantaran.jendela_selesai_detik')
            ? (int) $sampel['jumlah'] + 1
            : 1;

        if ($berturut < config('pengantaran.sample_selesai')) {
            Cache::put($kunci, ['jumlah' => $berturut, 'waktu' => $sekarang], now()->addMinute());

            return 'diantar';
        }

        Cache::forget($kunci);

        return $this->ubahStatus($pesanan, 'selesai');
    }

    /** Menandai jastiper sudah tiba di lokasi jastip (tahap 2) selagi status masih diproses. */
    private function catatKehadiranDiLokasi(Pesanan $pesanan, float $lat, float $lng): void
    {
        if ($pesanan->status !== 'diproses') {
            return;
        }

        $kunci = "pengantaran:dilokasi:{$pesanan->id}";
        if (Cache::has($kunci)) {
            return;
        }

        $daftarLokasi = $pesanan->postinganJastip?->lokasiPostinganJastip;
        if (! $daftarLokasi) {
            return;
        }

        foreach ($daftarLokasi as $lokasi) {
            $koordinat = app(GeokodeLokasi::class)->cari((string) $lokasi->nama_lokasi);
            if ($koordinat === null) {
                continue;
            }

            if ($this->jarak($lat, $lng, $koordinat['lat'], $koordinat['lng']) <= config('pengantaran.radius_lokasi')) {
                Cache::put($kunci, now()->timestamp, now()->addYear());
                // Beri tahu halaman pembeli yang memantau /sinkron agar memuat ulang progres.
                Cache::add('versi_data', 0);
                Cache::increment('versi_data');

                return;
            }
        }
    }

    /** Menyimpan posisi terakhir jastiper agar peta di halaman pembeli bisa memperbaruinya. */
    public function simpanLokasiTerakhir(int $idPesanan, float $lat, float $lng): void
    {
        Cache::put($this->kunciLokasi($idPesanan), [
            'lat' => $lat,
            'lng' => $lng,
            'waktu' => now()->timestamp,
        ], now()->addHour());
    }

    /** @return array{lat: float, lng: float, waktu: int}|null */
    public function lokasiTerakhir(int $idPesanan): ?array
    {
        $lokasi = Cache::get($this->kunciLokasi($idPesanan));

        return is_array($lokasi) ? $lokasi : null;
    }

    private function kunciLokasi(int $idPesanan): string
    {
        return "pengantaran:lokasi:{$idPesanan}";
    }

    private function kunciDebounce(int $idPesanan): string
    {
        return "pengantaran:selesai:{$idPesanan}";
    }

    private function ubahStatus(Pesanan $pesanan, string $statusBaru): string
    {
        return DB::transaction(function () use ($pesanan, $statusBaru) {
            $terkunci = Pesanan::lockForUpdate()->findOrFail($pesanan->id);
            $urutan = ['menunggu' => 1, 'diproses' => 2, 'diantar' => 3, 'selesai' => 4];
            $statusSekarang = $terkunci->status;

            if (($urutan[$statusBaru] ?? 0) <= ($urutan[$statusSekarang] ?? PHP_INT_MAX)) {
                return $statusSekarang;
            }

            $terkunci->update(['status' => $statusBaru]);
            $pesanan->status = $statusBaru;

            if ($statusBaru === 'selesai') {
                Notifikasi::create([
                    'user_id' => $terkunci->user_id,
                    'pesanan_id' => $terkunci->id,
                    'judul' => 'Status Pesanan',
                    'pesan' => 'Pesananmu sudah selesai. Jangan lupa beri penilaian ya!',
                    'tipe' => 'status_pesanan',
                    'is_read' => false,
                ]);
            }

            return $statusBaru;
        });
    }
}
