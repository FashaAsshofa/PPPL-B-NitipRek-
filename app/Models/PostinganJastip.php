<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PostinganJastip extends Model
{
    protected $table = 'postingan_jastip';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'foto',
        'deadline',
        'biaya_jasa',
        'status_jastip',
        'tag',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'datetime',
            'biaya_jasa' => 'decimal:2',
        ];
    }

    public function masihBuka(): bool
    {
        return $this->status_jastip === 'buka' && $this->deadline->isFuture();
    }

    /** Kelompok tab di Dashboard Jastip: tersedia, proses, selesai, atau gagal. */
    public function kelompokDashboard(): string
    {
        if ($this->masihBuka()) {
            return 'tersedia';
        }

        $status = $this->pesanan->pluck('status');

        // Tambahan UC-10 (Anggi): status diantar masih dianggap proses.
        return match (true) {
            $status->intersect(['menunggu', 'diproses', 'diantar'])->isNotEmpty() => 'proses',
            $status->contains('selesai') => 'selesai',
            default => 'gagal',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itemJastip(): HasMany
    {
        return $this->hasMany(ItemJastip::class, 'postingan_jastip_id');
    }

    /**
     * Revisi tampilan pembayaran (Anggi): daftar rekening transfer milik postingan
     * dalam bentuk [bank/e-wallet, nomor]. Bila jastiper belum mengisi rekening
     * transfer, pakai contoh dari desain Figma.
     *
     * @return array<int, array{0: string, 1: string}>
     */
    public function daftarRekeningTransfer(): array
    {
        $rekening = $this->metodePembayaran
            ->where('jenis', 'transfer')
            ->map(function ($metode) {
                // nomor_rekening disimpan sebagai "BANK - nomor".
                $bagian = array_map('trim', explode(' - ', (string) $metode->nomor_rekening, 2));

                return [$bagian[0], $bagian[1] ?? ''];
            })
            ->values()
            ->all();

        if ($rekening !== []) {
            return $rekening;
        }

        return [
            ['BNI', '5052626888'],
            ['ShopeePay', '95955585855'],
            ['Gopay', '0859441252658'],
        ];
    }

    public function metodePembayaran(): HasMany
    {
        return $this->hasMany(MetodePembayaran::class, 'postingan_jastip_id');
    }

    public function lokasiPostinganJastip(): HasMany
    {
        return $this->hasMany(LokasiPostinganJastip::class, 'postingan_jastip_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'postingan_jastip_id');
    }


    /**
     * UC-15 (SD 7.1.1.2.1): create(id_akun, data_postingan) mengembalikan id jastip.
     * Pemanggilan Eloquent biasa create([...]) tetap berlaku.
     */
    public static function create(array|int $id_akun = [], ?array $data_postingan = null): int|PostinganJastip
    {
        if (is_array($id_akun)) {
            return static::query()->create($id_akun);
        }

        $postingan = static::query()->create([
            'user_id' => $id_akun,
            'judul' => $data_postingan['judul'],
            'deskripsi' => $data_postingan['deskripsi'],
            'foto' => $data_postingan['foto'] ?? null,
            'deadline' => Carbon::parse($data_postingan['batas_waktu']),
            'biaya_jasa' => $data_postingan['ongkir'],
            'status_jastip' => 'buka',
            'tag' => $data_postingan['tag'] ?? null,
        ]);

        $postingan->lokasiPostinganJastip()->createMany(
            array_map(fn ($nama) => ['nama_lokasi' => $nama], array_values($data_postingan['lokasi']))
        );

        return $postingan->id;
    }
}
