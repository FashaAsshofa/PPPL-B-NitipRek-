<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ItemTemplateJastip extends Model
{
    protected $table = 'item_template_jastip';

    // Tabel tidak punya created_at / updated_at.
    public $timestamps = false;

    protected $fillable = [
        'template_jastip_id',
        'nama_item',
        'harga',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
        ];
    }

    public function templateJastip(): BelongsTo
    {
        return $this->belongsTo(TemplateJastip::class, 'template_jastip_id');
    }
}
