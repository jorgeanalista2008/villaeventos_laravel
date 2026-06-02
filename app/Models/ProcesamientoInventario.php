<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProcesamientoInventario extends Model
{
    protected $table = 'procesamiento_inventario';
    protected $fillable = [
        'idIngredienteOrigen',
        'cantidadOrigen',
        'idIngredienteDestino',
        'cantidadDestino',
        'costoUnitarioOrigen',
        'costoUnitarioDestino',
        'idUsuario',
        'fecha'
    ];

    public function ingredienteOrigen()
    {
        return $this->belongsTo(Ingrediente::class, 'idIngredienteOrigen');
    }

    public function ingredienteDestino()
    {
        return $this->belongsTo(Ingrediente::class, 'idIngredienteDestino');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }
}
