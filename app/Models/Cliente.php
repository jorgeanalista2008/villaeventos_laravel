<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'cliente';
    protected $fillable = [
        'nombre',
        'telefono',
        'email',
        'direccion',
        'notas',
        'fecha_registro',
        'estatus',
        'password',
        'latitud',
        'longitud',
        'recovery_token',
        'recovery_token_expiry'
    ];

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'idCliente');
    }
}
