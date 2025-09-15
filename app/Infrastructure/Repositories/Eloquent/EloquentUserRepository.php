<?php
namespace App\Infrastructure\Repositories\Eloquent;

use App\Domain\Repositories\UserRepositoryInterface;
use App\Models\User;

class EloquentUserRepository implements UserRepositoryInterface
{
    public function create(array $data)
    {
        return User::create($data);
    }

    public function findById(int $id)
    {
        return User::find($id);
    }

    public function getAll()
    {
        return User::where('role', 'employee')->orderBy('name')->get();
    }
}
