<?php

use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CalendarDayController;
use App\Http\Controllers\Api\ChildController;
use App\Http\Controllers\Api\ClassroomController;
use App\Http\Controllers\Api\DeviceTokenController;
use App\Http\Controllers\Api\EnrolmentController;
use App\Http\Controllers\Api\PbdRecordController;
use App\Http\Controllers\Api\SettingController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\SubjectController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('settings', [SettingController::class, 'index']);
    Route::post('device-tokens', [DeviceTokenController::class, 'store']);
    Route::delete('device-tokens/{token}', [DeviceTokenController::class, 'destroy']);

    // Parent app. Parents only get their linked children; staff can open any pupil.
    Route::get('children', [ChildController::class, 'index']);
    Route::get('children/{student}/attendance', [ChildController::class, 'attendance']);
    Route::get('children/{student}/pbd', [ChildController::class, 'pbd']);
    Route::get('children/{student}/activities', [ChildController::class, 'activities']);

    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('classrooms', [ClassroomController::class, 'index']);
        Route::get('classrooms/{classroom}', [ClassroomController::class, 'show']);
        Route::get('classrooms/{classroom}/attendance', [AttendanceController::class, 'classroom']);
        Route::get('students', [StudentController::class, 'index']);
        Route::get('students/{student}', [StudentController::class, 'show']);
        Route::get('subjects', [SubjectController::class, 'index']);

        Route::post('attendances/scan', [AttendanceController::class, 'scan']);
        Route::apiResource('attendances', AttendanceController::class)->except('destroy');
        Route::apiResource('pbd-records', PbdRecordController::class)->except('destroy');
        Route::apiResource('activities', ActivityController::class);
        Route::post('activities/{activity}/students', [ActivityController::class, 'addStudent']);
        Route::delete('activities/{activity}/students/{student}', [ActivityController::class, 'removeStudent']);
    });

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
        Route::apiResource('classrooms', ClassroomController::class)->except(['index', 'show']);
        Route::apiResource('students', StudentController::class)->only(['store', 'update']);
        Route::post('students/{student}/reissue-qr', [StudentController::class, 'reissueQr']);
        Route::post('students/{student}/guardians', [StudentController::class, 'addGuardian']);
        Route::delete('students/{student}/guardians/{user}', [StudentController::class, 'removeGuardian']);
        Route::apiResource('enrolments', EnrolmentController::class)->except('destroy');
        Route::apiResource('subjects', SubjectController::class)->except('index');
        Route::put('settings', [SettingController::class, 'update']);
        Route::get('calendar-days', [CalendarDayController::class, 'index']);
        Route::put('calendar-days/{date}', [CalendarDayController::class, 'update']);
        Route::get('audit-logs', [AuditLogController::class, 'index']);
    });
});
