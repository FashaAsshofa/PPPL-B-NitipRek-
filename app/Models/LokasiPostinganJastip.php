<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LokasiPostinganJastip extends Model
{
    protected $table = 'lokasi_postingan_jastip';

    // Tabel tidak punya created_at / updated_at.
    public $timestamps = false;

    protected $fillable = [
        'postingan_jastip_id',
        'nama_lokasi',
    ];

    public function postinganJastip(): BelongsTo
    {
        return $this->belongsTo(PostinganJastip::class, 'postingan_jastip_id');
    }
}
