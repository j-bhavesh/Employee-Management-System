<?php

use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\LeaveRequestController;
use App\Http\Controllers\Employee\LeaveController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role.guard:admin'])->prefix('admin')->group(function (): void {
    Route::get('employees', [EmployeeController::class, 'index']);
    Route::get('leave-requests', [LeaveRequestController::class, 'index']);
    Route::patch('leave-requests/{leaveRequest}', [LeaveRequestController::class, 'update']);
});

Route::middleware(['auth', 'role.guard:employee'])->prefix('employee')->group(function (): void {
    Route::get('leave-requests', [LeaveController::class, 'index']);
    Route::post('leave-requests', [LeaveController::class, 'store']);
});
