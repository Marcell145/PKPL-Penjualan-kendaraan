<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory;

    /**
     * Kolom yang boleh diisi mass-assignment
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Sembunyikan saat toArray()/JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting kolom (password otomatis di-hash)
     * - Sejak Laravel 10+, 'password' => 'hashed' akan meng-hash otomatis saat set.
     * - 'email_verified_at' ke datetime (jika pakai verifikasi email)
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Contoh accessor sederhana (opsional)
     * Mengembalikan inisial dari nama.
     */
    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim((string) $this->name));
        $ini = '';
        foreach ($parts as $p) {
            if ($p !== '') $ini .= mb_strtoupper(mb_substr($p, 0, 1));
        }
        return mb_substr($ini, 0, 3);
    }

    /**
     * Contoh relasi (opsional)
     * Misal user memiliki banyak Post.
     */
    // public function posts()
    // {
    //     return $this->hasMany(Post::class);
    // }

    /**
     * Contoh helper untuk membuat token dengan ability terbatas (opsional)
     */
    public function issueApiToken(string $name = 'auth_token', array $abilities = ['*']): string
    {
        return $this->createToken($name, $abilities)->plainTextToken;
    }

    /**
     * Contoh scope untuk filter role (opsional)
     */
    // public function scopeRole($query, string $role)
    // {
    //     return $query->where('role', $role);
    // }
}
