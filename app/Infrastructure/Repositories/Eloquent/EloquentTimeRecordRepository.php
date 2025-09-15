<?php
namespace App\Infrastructure\Repositories\Eloquent;

use App\Domain\Repositories\TimeRecordRepositoryInterface;
use App\Models\TimeRecord;

class EloquentTimeRecordRepository implements TimeRecordRepositoryInterface
{
    public function create(array $data)
    {
        return TimeRecord::create($data);
    }

    public function findById(int $id)
    {
        return TimeRecord::find($id);
    }

    public function getAll()
    {
        return TimeRecord::all();
    }

    public function getPaginatedAndFiltered(?string $startDate, ?string $endDate)
{
    return TimeRecord::query()
        ->with('user')
        ->when($startDate, function ($query, $startDate) {
            return $query->whereDate('recorded_at', '>=', $startDate);
        })
        ->when($endDate, function ($query, $endDate) {
            return $query->whereDate('recorded_at', '<=', $endDate);
        })
        ->latest('recorded_at')
        ->paginate(15);
}
}
