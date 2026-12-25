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

    /** UC-14 (SD 3.1.1.4): simpan menu template. */
    public static function createMany(int $id_template, array $menu): bool
    {
        foreach (array_values($menu) as $item) {
            static::query()->create([
                'template_jastip_id' => $id_template,
                'nama_item' => $item['nama_produk'],
                'harga' => $item['harga'],
            ]);
        }

        return true;
    }
}
