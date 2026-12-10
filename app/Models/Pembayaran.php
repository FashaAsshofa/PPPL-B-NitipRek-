<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pesanan_id',
        'metode_pembayaran_id',
        'nominal',
        'bukti_bayar',
        'status_verifikasi',
        'tgl_bayar',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'tgl_bayar' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    public function metodePembayaran(): BelongsTo
    {
        return $this->belongsTo(MetodePembayaran::class, 'metode_pembayaran_id');
    }


    /** UC-16 (SD 1.1.1.1): bukti pembayaran terbaru sebuah pesanan. */
    public static function getByPesanan(int $id_pesanan): ?Pembayaran
    {
        return static::with('metodePembayaran')
            ->where('pesanan_id', $id_pesanan)
            ->latest('id')
            ->first();
    }

    /** UC-16 (SD 4.1): ubah status verifikasi, mengembalikan id pesanannya. */
    public static function updateStatus(int $id_pembayaran, string $status): int
    {
        $pembayaran = static::findOrFail($id_pembayaran);
        $pembayaran->update(['status_verifikasi' => $status]);

        return $pembayaran->pesanan_id;
    }
}
