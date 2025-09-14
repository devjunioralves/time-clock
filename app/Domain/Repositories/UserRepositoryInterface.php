<?php
namespace App\Domain\Repositories;

interface UserRepositoryInterface
{
    public function create(array $data);
    public function findById(int $id);
    public function getAll();
}
