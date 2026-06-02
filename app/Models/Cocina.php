<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cocina extends Model
{
    protected $table = 'cocina';
    protected $fillable = ['nombre', 'estatus'];

    public function users()
    {
        return $this->hasMany(User::class, 'idCocina');
    }

    public function platos()
    {
        return $this->hasMany(Plato::class, 'idCocina');
    }
}
