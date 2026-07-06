<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Student;
use App\Http\Controllers\Teacher;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// ---- Authentication ----
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.attempt');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Generic /dashboard router — redirects to role-specific home.
Route::middleware('auth')->get('/dashboard', function () {
    return redirect(auth()->user()->dashboardRoute());
})->name('dashboard');

// Shared notification endpoints (any logged-in user).
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('/unread', [NotificationController::class, 'unread'])->name('unread');
    Route::post('/{id}/read', [NotificationController::class, 'markRead'])->name('read');
    Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
});

// ---- Admin ----
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('majors', Admin\MajorController::class)->except(['show']);
    Route::resource('academic-years', Admin\AcademicYearController::class)->except(['show']);
    Route::resource('semesters', Admin\SemesterController::class)->except(['show']);
    Route::resource('subjects', Admin\SubjectController::class)->except(['show']);
    Route::resource('teachers', Admin\TeacherController::class)->except(['show']);
    Route::resource('groups', Admin\GroupController::class)->except(['show']);
    Route::resource('students', Admin\StudentController::class)->except(['show']);
    Route::resource('course-assignments', Admin\CourseAssignmentController::class)->except(['show']);

    // Term grade sheets
    Route::get('term-sheets', [Admin\TermSheetController::class, 'form'])->name('term-sheets.form');
    Route::get('term-sheets/show', [Admin\TermSheetController::class, 'show'])->name('term-sheets.show');
    Route::get('term-sheets/export/pdf', [Admin\TermSheetController::class, 'pdf'])->name('term-sheets.pdf');
    Route::get('term-sheets/export/excel', [Admin\TermSheetController::class, 'excel'])->name('term-sheets.excel');
    Route::post('term-sheets/grade', [Admin\TermSheetController::class, 'updateGrade'])->name('term-sheets.grade');

    // Bulk imports
    Route::get('imports', [Admin\ImportController::class, 'index'])->name('imports.index');
    Route::post('imports/students', [Admin\ImportController::class, 'students'])->name('imports.students');
    Route::post('imports/teachers', [Admin\ImportController::class, 'teachers'])->name('imports.teachers');

    // Broadcast notifications
    Route::get('broadcasts', [Admin\BroadcastController::class, 'index'])->name('broadcasts.index');
    Route::get('broadcasts/create', [Admin\BroadcastController::class, 'create'])->name('broadcasts.create');
    Route::post('broadcasts', [Admin\BroadcastController::class, 'store'])->name('broadcasts.store');
});

// ---- Teacher ----
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('dashboard', [Teacher\DashboardController::class, 'index'])->name('dashboard');
    Route::get('assignments/{course_assignment}', [Teacher\AssignmentController::class, 'show'])->name('assignments.show');
    Route::post('assignments/{course_assignment}/grades', [Teacher\GradeController::class, 'upsert'])->name('assignments.grades');
    Route::post('assignments/{course_assignment}/lock', [Teacher\AssignmentController::class, 'lock'])->name('assignments.lock');
});

// ---- Student ----
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('dashboard', [Student\DashboardController::class, 'index'])->name('dashboard');
    Route::get('transcript', [Student\TranscriptController::class, 'show'])->name('transcript');
});
