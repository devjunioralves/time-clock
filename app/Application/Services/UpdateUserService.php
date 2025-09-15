<?php
namespace App\Application\Services;

use App\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;

class UpdateUserService
{
    public function __construct(private UserRepositoryInterface $userRepository) {}

    public function execute(int $userId, array $data): \App\Models\User
    {
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        unset($data['cpf']);

        return $this->userRepository->update($userId, $data);
    }
}
