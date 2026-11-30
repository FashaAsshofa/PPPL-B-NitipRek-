<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TemplateJastip extends Model
{
    protected $table = 'template_jastip';

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'ongkir',
        'foto',
        'batas_waktu',
        'tag',
    ];

    protected function casts(): array
    {
        return [
            'ongkir' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function itemTemplateJastip(): HasMany
    {
        return $this->hasMany(ItemTemplateJastip::class, 'template_jastip_id');
    }

    public function lokasiTemplateJastip(): HasMany
    {
        return $this->hasMany(LokasiTemplateJastip::class, 'template_jastip_id');
    }
}
