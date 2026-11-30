<?php

namespace App\Models;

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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itemJastip(): HasMany
    {
        return $this->hasMany(ItemJastip::class, 'postingan_jastip_id');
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
}
