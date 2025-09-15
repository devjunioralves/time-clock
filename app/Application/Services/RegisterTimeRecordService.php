<?php
namespace App\Application\Services;

use App\Domain\Repositories\TimeRecordRepositoryInterface;
use App\Models\TimeRecord;

class RegisterTimeRecordService
{
    public function __construct(private TimeRecordRepositoryInterface $timeRecordRepository) {}

    public function execute(int $userId): TimeRecord
    {
        $data = [
            'user_id' => $userId,
            'recorded_at' => now()
        ];

        return $this->timeRecordRepository->create($data);
    }
}
