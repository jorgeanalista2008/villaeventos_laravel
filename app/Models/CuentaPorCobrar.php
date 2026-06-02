<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CuentaPorCobrar extends Model
{
    protected $table = 'cuenta_por_cobrar';
    protected $fillable = ['idFactura', 'monto_total', 'monto_pagado', 'estatus', 'fecha_creacion', 'fecha_pago'];

    public function factura()
    {
        return $this->belongsTo(Factura::class, 'idFactura');
    }

    public function pagos()
    {
        return $this->hasMany(PagoCuentaCobrar::class, 'idCuenta');
    }
}
