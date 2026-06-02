<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoriaMenu extends Model
{
    protected $table = 'categoria_menu';
    protected $fillable = ['nombre', 'orden', 'estatus'];

    public function platos()
    {
        return $this->hasMany(Plato::class, 'idCategoria')->where('estatus', 1);
    }
}
