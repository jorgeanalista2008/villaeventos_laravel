<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contorno extends Model
{
    protected $table = 'contorno';
    protected $fillable = ['nombre', 'precio', 'estatus'];

    public function platos()
    {
        return $this->belongsToMany(Plato::class, 'plato_contorno', 'idContorno', 'idPlato');
    }

    public function recetas()
    {
        return $this->hasMany(RecetaContorno::class, 'idContorno');
    }
}
