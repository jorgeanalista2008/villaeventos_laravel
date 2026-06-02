<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CierreTurnoCocina extends Model
{
    protected $table = 'cierre_turno_cocina';
    protected $fillable = [
        'idUsuario',
        'idCocina',
        'fecha',
        'platos_preparados',
        'tiempo_promedio',
        'platos_retrasados',
        'mermas_cantidad',
        'mermas_costo',
        'insumos_procesados',
        'cerrado',
        'fecha_cierre'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }

    public function cocina()
    {
        return $this->belongsTo(Cocina::class, 'idCocina');
    }
}
