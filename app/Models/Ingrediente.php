<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingrediente extends Model
{
    protected $table = 'ingrediente';
    protected $fillable = [
        'nombre',
        'unidad_medida',
        'stock_actual',
        'stock_minimo',
        'costo_unitario',
        'imagen',
        'estatus',
        'es_porcion',
        'es_bebida'
    ];

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'idIngrediente');
    }
}
