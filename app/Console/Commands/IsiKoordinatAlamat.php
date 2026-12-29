<?php

namespace App\Console\Commands;

use App\Models\AlamatPengantaran;
use App\Services\GeokodeAlamat;
use Illuminate\Console\Command;

class IsiKoordinatAlamat extends Command
{
    protected $signature = 'pengantaran:isi-koordinat {--force : Geocode ulang alamat yang sudah punya koordinat}';

    protected $description = 'Mengisi latitude/longitude alamat pengantaran dari detail_alamat';

    public function handle(GeokodeAlamat $geokode): int
    {
        $alamat = AlamatPengantaran::query()
            ->when(! $this->option('force'), fn ($query) => $query->where(function ($query) {
                $query->whereNull('latitude')
                    ->orWhereNull('longitude')
                    ->orWhere(fn ($query) => $query->where('latitude', 0)->where('longitude', 0));
            }))
            ->get();

        $berhasil = 0;

        foreach ($alamat as $baris) {
            if ($geokode->isi($baris)) {
                $berhasil++;
            }
        }

        $this->info("Koordinat terisi: {$berhasil} dari {$alamat->count()} alamat.");

        return self::SUCCESS;
    }
}
