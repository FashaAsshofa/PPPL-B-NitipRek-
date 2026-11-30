<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItemJastip extends Model
{
    protected $table = 'item_jastip';

    protected $fillable = [
        'postingan_jastip_id',
        'nama_item',
        'harga',
        'stok',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'stok' => 'integer',
        ];
    }

    public function postinganJastip(): BelongsTo
    {
        return $this->belongsTo(PostinganJastip::class, 'postingan_jastip_id');
    }

    public function itemPesanan(): HasMany
    {
        return $this->hasMany(ItemPesanan::class, 'item_jastip_id');
    }
}
