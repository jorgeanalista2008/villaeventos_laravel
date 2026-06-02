<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Receta extends Model
{
    protected $table = 'receta';
    protected $fillable = ['idPlato', 'idIngrediente', 'cantidad'];

    public function plato()
    {
        return $this->belongsTo(Plato::class, 'idPlato');
    }

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class, 'idIngrediente');
    }
}
