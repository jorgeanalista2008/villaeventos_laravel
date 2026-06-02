<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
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
        'nombre',
        'nombreUsuario',
        'email',
        'password',
        'userLevel',
        'image',
        'ultimoLogin',
        'idReferido',
        'confirmacion',
        'perfil',
        'estatus',
        'idCocina',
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
            'password' => 'hashed',
            'ultimoLogin' => 'datetime',
        ];
    }

    /**
     * Get the user's role/level.
     */
    public function role()
    {
        return $this->belongsTo(UserLevel::class, 'userLevel');
    }

    /**
     * Get the kitchen assigned to the user.
     */
    public function cocina()
    {
        return $this->belongsTo(Cocina::class, 'idCocina');
    }

    /**
     * Helper to check user roles.
     */
    public function isAdmin(): bool
    {
        return $this->userLevel === 1;
    }

    public function isMesero(): bool
    {
        return $this->userLevel === 2;
    }

    public function isCocinero(): bool
    {
        return $this->userLevel === 3;
    }

    public function isCajero(): bool
    {
        return $this->userLevel === 4;
    }
}
