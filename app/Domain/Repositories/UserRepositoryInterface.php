<?php
namespace App\Domain\Repositories;

interface UserRepositoryInterface
{
    public function create(array $data);
    public function findById(int $id);
    public function getAll();
    public function update(int $id, array $data);
    public function delete(int $id);
}
