<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EmployeeVerificationController;
use App\Http\Controllers\Api\EmployeeImportController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RiskTypeController;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/employees/verify', [EmployeeVerificationController::class, 'verify']);
Route::middleware(['auth:sanctum', 'super.admin'])->post('/employees/import', [EmployeeImportController::class, 'import']);
Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('admins', UserController::class);

Route::middleware('auth:sanctum')->group(function () {
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
}) ;

Route::middleware(['auth:sanctum', 'super.admin'])->apiResource('risk-types',RiskTypeController::class);





// https://imacab-ssdi-api.test/sanctum/csrf-cookie
// https://imacab-ssdi-api.test/login
// https://imacab-ssdi-api.test/api/risk-types