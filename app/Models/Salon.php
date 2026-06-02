<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Salon extends Model
{
    protected $table = 'salon';
    protected $fillable = ['nombre', 'descripcion', 'estatus'];

    public function mesas()
    {
        return $this->hasMany(Mesa::class, 'idSalon')->where('estatus', 1);
    }
}
