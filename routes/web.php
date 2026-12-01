<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\TradeCourseController;
use App\Http\Controllers\CertificationController;
use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\TradeCourse;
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

    Route::resource('enrollments', EnrollmentController::class)
        ->only(['index', 'create', 'store']);

    Route::resource('certifications', CertificationController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
