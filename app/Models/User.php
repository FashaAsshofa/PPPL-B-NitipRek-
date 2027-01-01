<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
   protected $fillable = [
    'name',
    'username',   
    'email',
    'role',     
    'password',
];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function postinganJastip(): HasMany
    {
        return $this->hasMany(PostinganJastip::class, 'user_id');
    }

    public function templateJastip(): HasMany
    {
        return $this->hasMany(TemplateJastip::class, 'user_id');
    }

    public function alamatPengantaran(): HasMany
    {
        return $this->hasMany(AlamatPengantaran::class, 'user_id');
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'user_id');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'user_id');
    }

    /** Review yang diterima user ini sebagai jastiper. */
    public function reviewDiterima(): HasMany
    {
        return $this->hasMany(ReviewJastiper::class, 'jastiper_id');
    }

    /** URL foto profil lokal berdasarkan username, atau null jika belum tersedia. */
    public function avatarUrl(): ?string
    {
        $file = 'images/avatars/'.strtolower((string) $this->username).'.png';

        return is_file(public_path($file)) ? asset($file) : null;
    }
}
