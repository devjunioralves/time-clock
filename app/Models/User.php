<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'name',
        'cpf',
        'email',
        'password',
        'role',
        'born_at',
        'cep',
        'address',
        'number',
        'complement',
        'neighborhood',
        'city',
        'state',
        'manager_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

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
