<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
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


    /** UC-14 (SD 1.1.1.1): daftar template milik penjual. */
    public static function getBySeller(int $id_akun): Collection
    {
        return static::where('user_id', $id_akun)
            ->with(['lokasiTemplateJastip', 'itemTemplateJastip'])
            ->latest()
            ->get();
    }

    /**
     * UC-14 (SD 3.1.1.1.1): create(id_akun, data_template) mengembalikan id template.
     * Pemanggilan Eloquent biasa create([...]) tetap berlaku.
     */
    public static function create(array|int $id_akun = [], ?array $data_template = null): int|TemplateJastip
    {
        if (is_array($id_akun)) {
            return static::query()->create($id_akun);
        }

        $template = static::query()->create([
            'user_id' => $id_akun,
            'judul' => $data_template['judul'],
            'deskripsi' => $data_template['deskripsi'] ?? null,
            'ongkir' => $data_template['ongkir'],
            'foto' => $data_template['foto'] ?? null,
            'batas_waktu' => $data_template['batas_waktu'] ?? null,
            'tag' => $data_template['tag'] ?? null,
        ]);

        $template->lokasiTemplateJastip()->createMany(
            array_map(fn ($nama) => ['nama_lokasi' => $nama], array_values($data_template['lokasi'] ?? []))
        );

        return $template->id;
    }

    /** UC-14 (SD 3.1.1.1.2): simpan menu template ke item_template_jastip. */
    public static function createMany(int $id_template, array $menu): bool
    {
        static::findOrFail($id_template)->itemTemplateJastip()->createMany(
            array_map(fn ($item) => ['nama_item' => $item['nama_produk'], 'harga' => $item['harga']], array_values($menu))
        );

        return true;
    }
}
