<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\FieldApplicationController;
use App\Http\Controllers\Api\SupervisorController;
use App\Http\Controllers\Api\AdminController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\OrganizationController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth:sanctum','role:admin'])->group(function () {

    Route::get('/users', [UserController::class, 'index']);

});

Route::middleware(['auth:sanctum','role:student'])->group(function () {

    Route::get('/my-logbooks', [LogbookController::class, 'index']);

});

Route::middleware(['auth:sanctum','role:supervisor'])->group(function () {

    Route::get('/evaluations', [EvaluationController::class, 'index']);

});

Route::middleware([
    'auth:sanctum',
    'role:admin,coordinator'
])->group(function () {

    Route::post('/approve-application',);

});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

});

Route::middleware(['auth:sanctum', 'role:admin,coordinator'])->group(function () {

    Route::post('/applications/{id}/approve', [FieldApplicationController::class, 'approve']);

    Route::post('/applications/{id}/reject', [FieldApplicationController::class, 'reject']);

});

Route::middleware(['auth:sanctum', 'role:supervisor'])->group(function () {

    Route::get('/supervisor/students', [SupervisorController::class, 'myStudents']);
    Route::get('/supervisor/students/{id}/logbooks', [SupervisorController::class, 'studentLogbooks']);
    Route::post('/supervisor/evaluations/{placementId}', [SupervisorController::class, 'submitEvaluation']);

});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/admin/student-report/{id}', [AdminController::class, 'studentReport']);
    Route::get('/admin/students-report', [AdminController::class, 'allStudentsReport']);
    Route::get('/admin/insights', [AdminController::class, 'insights']);
});

Route::middleware(['auth:sanctum', 'role:admin,coordinator'])->group(function () {

    Route::get('/reports/student/{id}/pdf', [ReportController::class, 'studentReportPDF']);

});

Route::middleware(['auth:sanctum', 'role:admin,coordinator'])->group(function () {

    Route::apiResource('students', StudentController::class);

});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('organizations', OrganizationController::class);
});