<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bitacora extends Model
{
    protected $table = 'bitacora';
    protected $fillable = ['idUsuario', 'nombreUsuario', 'userLevel', 'accion', 'modulo', 'detalle', 'ip', 'fecha'];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }
}
