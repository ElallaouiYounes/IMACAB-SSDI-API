<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeVerificationController;
use App\Http\Controllers\Api\EmployeeImportController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RiskTypeController;
use App\Http\Controllers\Api\IncidentCategoryController;
use App\Http\Controllers\Api\IncidentItemController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\ZoneController;
use App\Http\Controllers\Api\IncidentController;
use App\Http\Controllers\Api\StatisticsController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/employees/verify', [EmployeeVerificationController::class, 'verify']);
// Route::middleware('employee.verified')->get('/risk-types/active', [RiskTypeController::class, 'activeRiskTypes']);

Route::middleware('employee.verified')->group(function () {
    Route::get('/risk-types/active', [RiskTypeController::class, 'activeRiskTypes']);
    Route::get('/incident-categories/active', [IncidentCategoryController::class, 'activeCategoriesWithItems']);
    Route::get('/zones/active',[ZoneController::class, 'activeZones']);
    Route::post('/incidents', [IncidentController::class, 'store']);
});

Route::middleware(['auth:sanctum', 'super.admin'])->post('/employees/import', [EmployeeImportController::class, 'import']);
Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('employees', EmployeeController::class);
Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('admins', UserController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
}) ;

Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('risk-types',RiskTypeController::class);
Route::middleware(['auth:sanctum', 'super.admin'])->get('/risk-types/options',[RiskTypeController::class, 'options']
);
Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('incident-categories', IncidentCategoryController::class);

Route::middleware(['auth:sanctum', 'super.admin'])->get('/incident-categories/options', [IncidentCategoryController::class, 'optionsByRiskType']
);

Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('incident-items', IncidentItemController::class);

Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('zones', ZoneController::class);

Route::middleware(['auth:sanctum', 'super.admin'])->patch('/incidents/{incident}/assign', [IncidentController::class, 'assign']);

Route::middleware(['auth:sanctum'])->group(function () {
    Route::apiResource('incidents', IncidentController::class)
        ->only(['index', 'show', 'update']);
});

Route::middleware(['auth:sanctum'])->get('/statistics', [StatisticsController::class, 'statistics']);