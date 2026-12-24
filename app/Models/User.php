<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function isAdministrator(): bool
    {
        return $this->role === 'administrator';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isViewer(): bool
    {
        return $this->role === 'viewer';
    }

    public function canModifyData(): bool
    {
        return in_array($this->role, ['administrator', 'staff'], true);
    }

    /**
     * Izin mencatat pengambilan sparepart, bukan izin mengubah data umum.
     *
     * 'teknisi' sengaja tidak dimasukkan ke canModifyData(): hampir semua
     * penulisan di aplikasi ini (Check Book, Work Order, katalog produk, master
     * data) hanya dijaga pertanyaan itu, jadi sekali masuk ke sana teknisi bisa
     * mengubah semuanya.
     */
    public function canWriteStock(): bool
    {
        return in_array($this->role, ['administrator', 'staff', 'teknisi'], true);
    }

    public function accessLogs()
    {
        return $this->hasMany(UserAccessLog::class);
    }
}

