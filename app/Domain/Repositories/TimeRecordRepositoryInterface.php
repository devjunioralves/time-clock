<?php
namespace App\Domain\Repositories;

interface TimeRecordRepositoryInterface
{
    public function create(array $data);
    public function getPaginatedAndFiltered(?string $startDate, ?string $endDate);
}
