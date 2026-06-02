<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    protected $table = 'movimiento_inventario';
    protected $fillable = ['idIngrediente', 'tipo', 'cantidad', 'motivo', 'idPedido', 'fecha'];

    public function ingrediente()
    {
        return $this->belongsTo(Ingrediente::class, 'idIngrediente');
    }

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'idPedido');
    }
}
