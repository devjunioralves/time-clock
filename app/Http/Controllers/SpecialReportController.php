<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpecialReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $sql = "
            SELECT
                tr.id AS record_id,
                employee.name AS employee_name,
                employee.cargo AS employee_role,
                TIMESTAMPDIFF(YEAR, employee.born_at, CURDATE()) AS employee_age,
                manager.name AS manager_name,
                tr.recorded_at
            FROM
                time_records AS tr
            INNER JOIN
                users AS employee ON tr.user_id = employee.id
            LEFT JOIN
                users AS manager ON employee.manager_id = manager.id
            WHERE 1=1
        ";

        $bindings = [];

        if ($startDate && $endDate) {
            $sql .= " AND DATE(tr.recorded_at) BETWEEN ? AND ?";
            $bindings[] = $startDate;
            $bindings[] = $endDate;
        }

        $sql .= " ORDER BY tr.recorded_at DESC";

        $records = DB::select($sql, $bindings);

        return view('reports.special-summary', compact('records'));
    }
}
