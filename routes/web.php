<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\ClassroomController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PbdController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('school-logo', [SettingController::class, 'logo'])->name('school-logo');

Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'destroy'])->name('logout');

    // Teachers use the web for daily work; parents only use the app.
    Route::middleware('role:admin,teacher')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('export/today', [DashboardController::class, 'export'])->name('dashboard.export');

        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::put('attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');

        Route::get('pbd', [PbdController::class, 'index'])->name('pbd.index');
        Route::post('pbd', [PbdController::class, 'store'])->name('pbd.store');

        Route::resource('activities', ActivityController::class);
        Route::post('activities/{activity}/students', [ActivityController::class, 'addStudent'])->name('activities.students.store');
        Route::delete('activities/{activity}/students/{student}', [ActivityController::class, 'removeStudent'])->name('activities.students.destroy');

        Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/export', [ReportController::class, 'export'])->name('reports.export');
    });

    Route::middleware('role:admin')->group(function () {
        Route::resource('students', StudentController::class)->except('destroy');
        Route::put('students/{student}/enrolment', [StudentController::class, 'enrol'])->name('students.enrol');
        Route::post('students/{student}/reissue-qr', [StudentController::class, 'reissueQr'])->name('students.reissue-qr');
        Route::post('students/{student}/guardians', [StudentController::class, 'addGuardian'])->name('students.guardians.store');
        Route::delete('students/{student}/guardians/{user}', [StudentController::class, 'removeGuardian'])->name('students.guardians.destroy');
        Route::get('students/{student}/card', [CardController::class, 'student'])->name('students.card');

        Route::resource('classrooms', ClassroomController::class);
        Route::get('classrooms/{classroom}/cards', [CardController::class, 'classroom'])->name('classrooms.cards');
        Route::put('classrooms/{classroom}/subjects', [ClassroomController::class, 'subjects'])->name('classrooms.subjects');

        Route::resource('users', UserController::class)->except(['show', 'destroy']);
        Route::patch('users/{user}/active', [UserController::class, 'toggleActive'])->name('users.toggle-active');

        Route::resource('subjects', SubjectController::class)->only(['index', 'store', 'update', 'destroy']);

        Route::get('calendar', [CalendarController::class, 'index'])->name('calendar.index');
        Route::put('calendar/{date}', [CalendarController::class, 'update'])->name('calendar.update');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::get('audit-log', [AuditLogController::class, 'index'])->name('audit-log.index');
    });
});
