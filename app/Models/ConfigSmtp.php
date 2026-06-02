<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfigSmtp extends Model
{
    protected $table = 'config_smtp';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['key', 'val'];
}
