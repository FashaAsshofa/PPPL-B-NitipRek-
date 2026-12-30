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
        'latitude',
        'longitude',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
        ];
    }

    /** Koordinat valid: tidak kosong dan bukan (0, 0) yang berarti belum di-geocode. */
    public function punyaKoordinat(): bool
    {
        return $this->latitude !== null
            && $this->longitude !== null
            && ! ((float) $this->latitude === 0.0 && (float) $this->longitude === 0.0);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'alamat_pengantaran_id');
    }
}
