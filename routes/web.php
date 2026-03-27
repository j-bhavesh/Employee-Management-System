<?php

use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ExperienceController as AdminExperienceController;
use App\Http\Controllers\Admin\LeaveRequestController;
use App\Http\Controllers\Admin\QualificationController as AdminQualificationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Auth\OtpPasswordResetController;
use App\Http\Controllers\Employee\ExperienceController as EmployeeExperienceController;
use App\Http\Controllers\Employee\LeaveController;
use App\Http\Controllers\Employee\ProfileController;
use App\Http\Controllers\Employee\QualificationController as EmployeeQualificationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Auth::routes();

Route::get('/forgot-password-otp', [OtpPasswordResetController::class, 'showRequestForm'])->name('password.otp.request');
Route::post('/forgot-password-otp', [OtpPasswordResetController::class, 'sendOtp'])->name('password.otp.send');
Route::get('/forgot-password-otp/verify', [OtpPasswordResetController::class, 'showVerifyForm'])->name('password.otp.verify.form');
Route::post('/forgot-password-otp/verify', [OtpPasswordResetController::class, 'verifyOtp'])->name('password.otp.verify');

Route::middleware('auth')->group(function (): void {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    Route::prefix('admin')->name('admin.')->middleware('role.guard:admin')->group(function (): void {
        Route::resource('employees', EmployeeController::class);
        Route::get('reports/employees.csv', [ReportController::class, 'employeesCsv'])->name('reports.employees.csv');
        Route::get('reports/leaves.csv', [ReportController::class, 'leavesCsv'])->name('reports.leaves.csv');
        Route::resource('employees.qualifications', AdminQualificationController::class)->except(['show']);
        Route::resource('employees.experiences', AdminExperienceController::class)->except(['show']);
        Route::get('leave-requests', [LeaveRequestController::class, 'index'])->name('leave-requests.index');
        Route::patch('leave-requests/{leaveRequest}', [LeaveRequestController::class, 'update'])->name('leave-requests.update');
    });

    Route::prefix('employee')->name('employee.')->middleware('role.guard:employee')->group(function (): void {
        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::resource('leave-requests', LeaveController::class)->except(['edit', 'update']);
        Route::resource('qualifications', EmployeeQualificationController::class)->except(['show']);
        Route::resource('experiences', EmployeeExperienceController::class)->except(['show']);
    });
});
