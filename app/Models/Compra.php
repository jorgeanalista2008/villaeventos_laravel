<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compra';
    protected $fillable = ['idProveedor', 'idUsuario', 'total', 'nota', 'fecha'];

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'idProveedor');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleCompra::class, 'idCompra');
    }
}
