<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Application\Services\RegisterTimeRecordService;
use App\Domain\Repositories\TimeRecordRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class TimeRecordController extends Controller
{
    public function __construct(
        private RegisterTimeRecordService $registerTimeRecordService,
        private TimeRecordRepositoryInterface $timeRecordRepository
        ) {}

    public function store(Request $request)
    {
        try {
            $this->registerTimeRecordService->execute(Auth::id());
            return back()->with('success', 'Ponto registrado com sucesso às ' . now()->format('H:i:s'));
        } catch (\Exception $e) {
            return back()->with('error', 'Ocorreu um erro ao registrar o ponto.');
        }
    }

    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $timeRecords = $this->timeRecordRepository->getPaginatedAndFiltered($startDate, $endDate);

        return view('timerecords.index', compact('timeRecords'));
    }
}
