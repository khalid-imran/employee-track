<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\ReportController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Broadcasting authentication
Broadcast::routes(['middleware' => ['auth:sanctum']]);

// Public routes
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Employee routes (for employees)
    Route::middleware('employee')->group(function () {
        // Attendance routes
        Route::post('/attendance/login', [AttendanceController::class, 'login']);
        Route::post('/attendance/logout', [AttendanceController::class, 'logout']);
        Route::post('/attendance/late-reason', [AttendanceController::class, 'updateLateReason']);
        Route::post('/attendance/early-exit-reason', [AttendanceController::class, 'updateEarlyExitReason']);
        Route::get('/attendance/history', [AttendanceController::class, 'history']);
        Route::get('/attendance/status', [AttendanceController::class, 'status']);

        // Status routes
        Route::post('/status/change', [StatusController::class, 'changeStatus']);
        Route::get('/status/history', [StatusController::class, 'history']);
        Route::get('/status/current', [StatusController::class, 'current']);
    });

    // Admin routes
    Route::middleware('admin')->group(function () {
        // Employee CRUD
        Route::apiResource('employees', EmployeeController::class);
        
        // Reports
        Route::get('/reports', [ReportController::class, 'index']);
        Route::get('/reports/summary', [ReportController::class, 'summary']);
        Route::get('/reports/analytics', [ReportController::class, 'analytics']);
        Route::get('/reports/export', [ReportController::class, 'export']);
        Route::get('/reports/employee/{id}', [ReportController::class, 'employeeActivity']);
        Route::get('/reports/employee/{id}/export', [ReportController::class, 'exportEmployee']);
        
        // Admin late notes
        Route::post('/attendance/{id}/admin-note', [AttendanceController::class, 'addAdminLateNote']);
    });
});
