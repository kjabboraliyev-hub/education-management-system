<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\GradeController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Protected routes
Route::middleware(['auth', 'verified'])->group(function () {
    
    // Dashboard - all authenticated users
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Grades Export - Authenticated users
    Route::get('/grades/export-pdf', [GradeController::class, 'exportPdf'])->name('grades.export-pdf');
    
    // Admin only routes
    // Admin only routes
    Route::middleware(['role:admin'])->prefix('admin')->as('admin.')->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('teachers', TeacherController::class);
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    });
    
    // Admin and Teacher routes
    Route::middleware(['role:teacher'])->group(function () {
        Route::resource('courses', CourseController::class);
        Route::post('courses/{course}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
        Route::delete('courses/{course}/students/{student}', [CourseController::class, 'unenroll'])->name('courses.unenroll');
        
        Route::resource('lessons', LessonController::class);
        Route::resource('grades', GradeController::class);
    });
    
    // Export routes - Admin and Teacher
    Route::middleware(['role:teacher'])->group(function () {
        Route::get('/reports/students/export', [ReportController::class, 'exportStudents'])->name('reports.students.export');
        Route::get('/reports/grades/export', [ReportController::class, 'exportGrades'])->name('reports.grades.export');
        Route::get('/reports/student/{id}/transcript', [ReportController::class, 'studentTranscript'])->name('reports.student.transcript');
        Route::get('/reports/course/{id}/report', [ReportController::class, 'courseReport'])->name('reports.course.report');
    });
});

require __DIR__.'/auth.php';
