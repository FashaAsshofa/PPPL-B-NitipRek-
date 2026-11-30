<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
}
