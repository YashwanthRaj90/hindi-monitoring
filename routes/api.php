<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DesignationController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('designations', DesignationController::class);
    Route::apiResource('trainings', TrainingController::class);
    Route::apiResource('departments', DepartmentController::class);

    Route::get('/reports/monthly', [ReportController::class, 'monthlyReport']);
    Route::get('/reports/monthly-breakdown', [ReportController::class, 'monthlyBreakdown']);

});
Route::middleware(['auth:sanctum','role:admin'])->group(function () {

    Route::apiResource('employees', EmployeeController::class);
    Route::apiResource('designations', DesignationController::class);

});
Route::middleware(['auth:sanctum','role:staff|admin'])->group(function () {

    Route::get('/reports/monthly', [ReportController::class, 'monthlyReport']);

});