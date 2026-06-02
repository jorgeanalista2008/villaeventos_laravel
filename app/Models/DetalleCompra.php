<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleCompra extends Model
{
    protected $table = 'detalle_compra';
    protected $fillable = ['idCompra', 'idIngrediente', 'cantidad', 'costo_unitario', 'subtotal'];

    public function compra()
    {
        return $this->belongsTo(Compra::class, 'idCompra');
    }

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class, 'idIngrediente');
    }
}
