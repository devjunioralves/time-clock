<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SpecialReportController;
use App\Http\Controllers\TimeRecordController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/timerecord/store', [TimeRecordController::class, 'store'])->name('timerecord.store');
});

Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::resource('employees', EmployeeController::class);
    Route::get('/time-records', [\App\Http\Controllers\TimeRecordController::class, 'index'])->name('timerecords.index');
    Route::get('/reports/special-summary', [SpecialReportController::class, 'index'])->name('reports.special-summary');
});

require __DIR__.'/auth.php';
