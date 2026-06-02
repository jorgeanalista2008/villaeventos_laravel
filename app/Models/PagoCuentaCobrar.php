<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagoCuentaCobrar extends Model
{
    protected $table = 'pago_cuenta_cobrar';
    protected $fillable = ['idCuenta', 'monto', 'metodo_pago', 'referencia', 'fecha', 'nota'];

    public function cuenta()
    {
        return $this->belongsTo(CuentaPorCobrar::class, 'idCuenta');
    }
}
