<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    // Tabel hanya punya created_at (tanpa updated_at).
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'pesanan_id',
        'judul',
        'pesan',
        'tipe',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }


    /**
     * UC-16 (SD 5.3.1): create(id_pembeli, pesan). id_pesanan opsional untuk mengisi notifikasi.pesanan_id.
     * Pemanggilan Eloquent biasa create([...]) tetap berlaku.
     */
    public static function create(array|int $id_pembeli = [], ?string $pesan = null, ?int $id_pesanan = null): bool|Notifikasi
    {
        if (is_array($id_pembeli)) {
            return static::query()->create($id_pembeli);
        }

        return static::query()->create([
            'user_id' => $id_pembeli,
            'pesanan_id' => $id_pesanan,
            'judul' => 'Jastip di ACC!',
            'pesan' => $pesan,
            'tipe' => 'status_pesanan',
            'is_read' => false,
        ])->exists;
    }
}
