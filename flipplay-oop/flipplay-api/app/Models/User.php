<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    public const ROLE_USER = 'user';
    public const ROLE_CREATOR = 'creator';

    // 'role' SENGAJA tidak ada di $fillable, jadi tidak bisa diisi lewat mass assignment
    // (register tidak bisa memilih role sendiri)
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Nilai awal di memori, sama dengan default di database
    protected $attributes = [
        'role' => self::ROLE_USER,
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: satu User mengoleksi banyak Media (many-to-many)
    public function media(): BelongsToMany
    {
        return $this->belongsToMany(Media::class)->withTimestamps();
    }

    public function isCreator(): bool
    {
        return $this->role === self::ROLE_CREATOR;
    }

    // ---------- Kontrak JWTSubject ----------

    // Isi klaim "sub" di dalam token
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    // Klaim tambahan. Dikosongkan: role selalu dibaca dari database agar tidak basi
    public function getJWTCustomClaims(): array
    {
        return [];
    }
}