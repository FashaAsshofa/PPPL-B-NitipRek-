<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Cache;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'user_id',
        'postingan_jastip_id',
        'alamat_pengantaran_id',
        'status',
        'total_bayar',
        'tgl_pesan',
    ];

    protected function casts(): array
    {
        return [
            'total_bayar' => 'decimal:2',
            'tgl_pesan' => 'datetime',
        ];
    }

    /** Pembeli (pemilik pesanan). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function postinganJastip(): BelongsTo
    {
        return $this->belongsTo(PostinganJastip::class, 'postingan_jastip_id');
    }

    public function alamatPengantaran(): BelongsTo
    {
        return $this->belongsTo(AlamatPengantaran::class, 'alamat_pengantaran_id');
    }

    public function itemPesanan(): HasMany
    {
        return $this->hasMany(ItemPesanan::class, 'pesanan_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'pesanan_id');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'pesanan_id');
    }

    public function reviewJastiper(): HasOne
    {
        return $this->hasOne(ReviewJastiper::class, 'pesanan_id');
    }


    /** UC-13 (SD 1.1.1.1): riwayat pesanan milik pembeli. */
    public static function getByPembeli(int $id_akun): Collection
    {
        return static::where('user_id', $id_akun)
            ->with(['postinganJastip.user', 'itemPesanan.itemJastip', 'pembayaran'])
            ->latest('tgl_pesan')
            ->get();
    }

    /**
     * Tahap visual progres pesanan:
     * selesai=4, diantar=3, diproses=2 bila jastiper sudah tiba di lokasi jastip (diproses=1 bila belum), selain itu=1.
     */
    public function getTahapProgresAttribute(): int
    {
        return match ($this->status) {
            'selesai' => 4,
            'diantar' => 3,
            'diproses' => Cache::has("pengantaran:dilokasi:{$this->id}") ? 2 : 1,
            default => 1,
        };
    }

    /** UC-13 (SD 2.1.1.1): riwayat pesanan pembeli pada satu status (atau beberapa status). */
    public static function getByPembeliStatus(int $id_akun, string|array $status): Collection
    {
        // Tambahan UC-10 (Anggi): tab proses mencakup status diproses dan diantar.
        return static::where('user_id', $id_akun)
            ->whereIn('status', (array) $status)
            ->with(['postinganJastip.user', 'itemPesanan.itemJastip', 'pembayaran'])
            ->latest('tgl_pesan')
            ->get();
    }

    /** UC-16 (SD 5.2.1): ubah status pesanan, mengembalikan id pembeli. */
    public static function updateStatus(int $id_pesanan, string $status): int
    {
        $pesanan = static::findOrFail($id_pesanan);
        $pesanan->update(['status' => $status]);

        return $pesanan->user_id;
    }
}
