<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'nip',
        'jabatan',
        'unit_kerja',
        'nomor_hp',
        'role',
        'avatar',        // Tambahkan ini
         'alamat',         // Tambahkan ini
        'nomor_telepon',  // Tambahkan ini
        // HAPUS: 'download_status', // Dihapus karena tidak diperlukan di user
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        // HAPUS: 'download_status' => 'boolean',
    ];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole($role): bool
    {
        if (is_string($role)) {
            return $this->roles()->where('name', $role)->exists();
        }
        
        return $role->intersect($this->roles)->isNotEmpty();
    }

    public function assignRole($role): void
    {
        if (is_string($role)) {
            $role = Role::where('name', $role)->first();
        }
        
        if ($role) {
            $this->roles()->syncWithoutDetaching([$role->id]);
        }
    }

    public function pulsaRequests(): HasMany
    {
        return $this->hasMany(PulsaRequest::class);
    }

    public function approvedRequests(): HasMany
    {
        return $this->hasMany(PulsaRequest::class, 'approved_by');
    }

    // Helper method untuk cek admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}