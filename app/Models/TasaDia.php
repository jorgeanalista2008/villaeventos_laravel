<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TasaDia extends Model
{
    protected $table = 'tasa_dia';
    protected $fillable = ['tasa', 'fecha', 'estatus'];
}
