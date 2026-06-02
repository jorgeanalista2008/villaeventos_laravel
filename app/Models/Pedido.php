<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $table = 'pedido';
    protected $fillable = [
        'idMesa',
        'idMesero',
        'idCliente',
        'estatus',
        'total',
        'nota',
        'fecha',
        'fecha_edicion',
        'motivo_cancelacion',
        'latitud',
        'longitud',
        'costo_delivery'
    ];

    public function mesa()
    {
        return $this->belongsTo(Mesa::class, 'idMesa');
    }

    public function mesero()
    {
        return $this->belongsTo(User::class, 'idMesero');
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'idCliente');
    }

    public function detalles()
    {
        return $this->hasMany(DetallePedido::class, 'idPedido');
    }

    public function factura()
    {
        return $this->hasOne(Factura::class, 'idPedido');
    }
}
