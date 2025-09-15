<?php
namespace App\Application\Services;

use App\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class CreateUserService
{
    private $userRepository;

    public function __construct(UserRepositoryInterface $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function execute(array $data): \App\Models\User
    {
        $userData = [
            'name' => $data['name'],
            'cpf' => preg_replace('/\D/', '', $data['cpf']),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'employee',
            'born_at' => $data['born_at'],
            'cep' => preg_replace('/\D/', '', $data['cep']),
            'address' => $data['address'],
            'number' => $data['number'],
            'complement' => $data['complement'] ?? null,
            'neighborhood' => $data['neighborhood'],
            'city' => $data['city'],
            'state' => $data['state'],
            'manager_id' => Auth::id(),
        ];

        return $this->userRepository->create($userData);
    }
}
