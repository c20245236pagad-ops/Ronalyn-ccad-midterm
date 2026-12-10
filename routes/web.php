<?php

use App\Http\Controllers\CertificationController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\TradeCourseController;
use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\TradeCourse;
use App\Models\Trainee;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('dashboard', [
            'stats' => [
                'courses' => TradeCourse::count(),
                'instructors' => Instructor::count(),
                'trainees' => Trainee::count(),
                'enrollments' => Enrollment::count(),
                'certifications' => Certification::where('cert_status', 'Certified')->count(),
                'retakes' => Certification::where('cert_status', 'Needs Retake')->count(),
            ],
            'recentCertifications' => Certification::with([
                'enrollment.trainee',
                'enrollment.tradeCourse',
            ])->latest()->take(8)->get(),
        ]);
    })->name('dashboard');

    Route::resource('trade-courses', TradeCourseController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    Route::resource('instructors', InstructorController::class)
        ->only(['create', 'store']);

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);

    Route::resource('certifications', CertificationController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
