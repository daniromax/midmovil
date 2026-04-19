<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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

    // relación N:M con smartphones a través de la tabla favoritos
    public function smartphones(): BelongsToMany
    {
        return $this->belongsToMany(Smartphone::class, 'favoritos', 'user_id', 'smartphone_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
