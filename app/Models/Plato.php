<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plato extends Model
{
    protected $table = 'plato';
    protected $fillable = [
        'idCategoria',
        'nombre',
        'descripcion',
        'precio',
        'costo',
        'imagen',
        'estatus',
        'idCocina',
        'tiempo_coccion',
        'opciones_preparacion',
        'idIngrediente',
        'mostrar_web'
    ];

    public function categoria()
    {
        return $this->belongsTo(CategoriaMenu::class, 'idCategoria');
    }

    public function cocina()
    {
        return $this->belongsTo(Cocina::class, 'idCocina');
    }

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class, 'idIngrediente');
    }

    public function recetas()
    {
        return $this->hasMany(Receta::class, 'idPlato');
    }

    public function contornos()
    {
        return $this->belongsToMany(Contorno::class, 'plato_contorno', 'idPlato', 'idContorno');
    }
}
