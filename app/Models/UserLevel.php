<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLevel extends Model
{
    protected $table = 'userlevel';
    protected $fillable = ['nombreLevel', 'numeroLevel', 'estatus'];

    public function users()
    {
        return $this->hasMany(User::class, 'userLevel');
    }
}
