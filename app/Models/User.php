<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPemilik(): bool
    {
        return $this->role === 'pemilik';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    public function hasFullAccess(): bool
    {
        return in_array($this->role, ['admin', 'pemilik']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match($this->role) {
            'admin'    => 'Admin',
            'pemilik'  => 'Pemilik',
            'karyawan' => 'Karyawan',
            default    => 'Unknown',
        };
    }

    public function histories()
    {
        return $this->hasMany(History::class);
    }
}
