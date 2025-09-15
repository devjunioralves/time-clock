<?php
namespace App\Domain\Services;

interface CepServiceInterface
{
    public function find(string $cep): ?array;
}
