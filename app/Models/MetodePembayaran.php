<?php

namespace App\Models;

use Illuminate\Support\Facades\Validator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MetodePembayaran extends Model
{
    protected $table = 'metode_pembayaran';

    protected $fillable = [
        'postingan_jastip_id',
        'nama_penerima',
        'jenis',
        'nomor_rekening',
        'gambar_qris',
    ];

    public function postinganJastip(): BelongsTo
    {
        return $this->belongsTo(PostinganJastip::class, 'postingan_jastip_id');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'metode_pembayaran_id');
    }


    /** UC-15 (SD 7.1.1.1): minimal satu metode, QRIS punya gambar, transfer punya nomor rekening. */
    public static function validasi(array $list_metode): bool
    {
        return Validator::make(['list_metode' => $list_metode], [
            'list_metode' => ['required', 'array', 'min:1'],
            'list_metode.*.jenis' => ['required', 'in:qris,transfer'],
            'list_metode.*.gambar_qris' => ['required_if:list_metode.*.jenis,qris', 'string'],
            'list_metode.*.nomor_rekening' => ['required_if:list_metode.*.jenis,transfer', 'string', 'max:255'],
        ])->passes();
    }

    /** UC-15 (SD 7.1.1.2.3): simpan metode pembayaran sebuah postingan. */
    public static function createMany(int $id_jastip, array $list_metode): bool
    {
        $postingan = PostinganJastip::with('user')->findOrFail($id_jastip);

        $postingan->metodePembayaran()->createMany(
            array_map(fn ($metode) => [
                'nama_penerima' => $postingan->user->name,
                'jenis' => $metode['jenis'],
                'nomor_rekening' => $metode['nomor_rekening'] ?? null,
                'gambar_qris' => $metode['gambar_qris'] ?? null,
            ], array_values($list_metode))
        );

        return true;
    }
}
