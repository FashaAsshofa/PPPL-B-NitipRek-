<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlamatPengantaran extends Model
{
    protected $table = 'alamat_pengantaran';

    protected $fillable = [
        'user_id',
        'label',
        'penerima',
        'detail_alamat',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'alamat_pengantaran_id');
    }
}
