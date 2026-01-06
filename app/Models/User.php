<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser; // IMPORT INI WAJIB
use Filament\Panel; // IMPORT INI WAJIB
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements FilamentUser // TAMBAHKAN IMPLEMENTS INI
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Kolom role Anda
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

  public function canAccessPanel(Panel $panel): bool
{
    // Pastikan ini mengizinkan keduanya agar bisa login, tapi nanti menu kita batasi
    return in_array($this->role, ['admin', 'user']);
}

    // Relasi yang sudah Anda miliki tetap aman
    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
}