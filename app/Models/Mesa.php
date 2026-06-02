<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    protected $table = 'mesa';
    protected $fillable = ['idSalon', 'numero', 'capacidad', 'estado', 'estatus'];

    public function salon()
    {
        return $this->belongsTo(Salon::class, 'idSalon');
    }

    public function pedidos()
    {
        return $this->hasMany(Pedido::class, 'idMesa');
    }
}
