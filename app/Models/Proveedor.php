<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedor';
    protected $fillable = ['nombre', 'contacto', 'telefono', 'email', 'direccion', 'notas', 'estatus'];

    public function compras()
    {
        return $this->hasMany(Compra::class, 'idProveedor');
    }
}
