<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecetaContorno extends Model
{
    protected $table = 'receta_contorno';
    protected $fillable = ['idContorno', 'idIngrediente', 'cantidad'];

    public function contorno()
    {
        return $this->belongsTo(Contorno::class, 'idContorno');
    }

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class, 'idIngrediente');
    }
}
