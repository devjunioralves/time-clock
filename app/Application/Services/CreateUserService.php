<?php
namespace App\Application\Services;

use App\Domain\Repositories\UserRepositoryInterface;
use App\Domain\Services\CepServiceInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class CreateUserService
{
    private $userRepository;
    private $cepService;

    public function __construct(UserRepositoryInterface $userRepository, CepServiceInterface $cepService)
    {
        $this->userRepository = $userRepository;
        $this->cepService = $cepService;
    }

    public function execute(array $data): \App\Models\User
    {
        $address = $this->cepService->find($data['cep']);
        if (!$address) {
            throw new \Exception("CEP inválido ou não encontrado.");
        }

        $userData = [
            'name' => $data['name'],
            'cpf' => preg_replace('/\D/', '', $data['cpf']),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'employee',
            'born_at' => $data['born_at'],
            'cep' => $data['cep'],
            'address' => $address['address'],
            'number' => $data['number'],
            'complement' => $data['complement'] ?? null,
            'neighborhood' => $address['neighborhood'],
            'city' => $address['city'],
            'state' => $address['state'],
            'manager_id' => Auth::id(),
        ];

        return $this->userRepository->create($userData);
    }
}
