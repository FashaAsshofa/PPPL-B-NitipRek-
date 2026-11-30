<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewJastiper extends Model
{
    protected $table = 'review_jastiper';

    protected $fillable = [
        'pesanan_id',
        'jastiper_id',
        'rating',
        'tgl_review',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'tgl_review' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }

    /** Jastiper yang direview. */
    public function jastiper(): BelongsTo
    {
        return $this->belongsTo(User::class, 'jastiper_id');
    }
}
