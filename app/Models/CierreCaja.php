<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CierreCaja extends Model
{
    protected $table = 'cierre_caja';
    protected $fillable = [
        'idUsuario',
        'fecha',
        'total_efectivo',
        'total_tarjeta',
        'total_transferencia',
        'total_mixto',
        'total_general',
        'total_facturas',
        'cerrado',
        'fecha_cierre'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }
}
