<?php
namespace App\Infrastructure\Services;

use App\Domain\Services\CepServiceInterface;
use Illuminate\Support\Facades\Http;

class ViaCepService implements CepServiceInterface
{
    public function find(string $cep): ?array
    {
        $response = Http::get("https://viacep.com.br/ws/{$cep}/json/");
        if ($response->successful() && !isset($response->json()['erro'])) {
            return $response->json();
        }
        return null;
    }
}
