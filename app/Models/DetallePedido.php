<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedido';
    protected $fillable = [
        'idPedido',
        'idPlato',
        'cantidad',
        'precio_unitario',
        'nota',
        'estatus',
        'fecha_preparacion',
        'fecha_listo',
        'idCocinero'
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'idPedido');
    }

    public function plato()
    {
        return $this->belongsTo(Plato::class, 'idPlato');
    }

    public function cocinero()
    {
        return $this->belongsTo(User::class, 'idCocinero');
    }

    public function contornos()
    {
        return $this->belongsToMany(Contorno::class, 'detalle_pedido_contorno', 'idDetallePedido', 'idContorno')
                    ->withPivot('cantidad', 'precio_unitario');
    }
}
