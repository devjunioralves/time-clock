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
}
