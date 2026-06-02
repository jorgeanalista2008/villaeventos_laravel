<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Factura extends Model
{
    protected $table = 'factura';
    protected $fillable = [
        'idPedido',
        'idCajero',
        'subtotal',
        'impuesto',
        'total',
        'descuento',
        'metodo_pago',
        'fecha',
        'nombre_cliente',
        'documento_cliente',
        'direccion_cliente',
        'telefono_cliente',
        'tasa',
        'email_cliente'
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'idPedido');
    }

    public function cajero()
    {
        return $this->belongsTo(User::class, 'idCajero');
    }

    public function cuentaPorCobrar()
    {
        return $this->hasOne(CuentaPorCobrar::class, 'idFactura');
    }
}
