<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    public function gestor()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function funcionarios()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    public function timeRecords()
    {
        return $this->hasMany(TimeRecord::class);
    }
}
