<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
    ];
    // Profile enhancement: ensured phone fillable for updates

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    // Relationship dengan Team
    public function team()
    {
        return $this->hasOne(Team::class, 'user_id');
    }

    // Check if user is ketua
    public function isKetua()
    {
        return $this->role === 'ketua';
    }

    // Check if user has registered team
    public function hasTeam()
    {
        return $this->team()->exists();
    }
}