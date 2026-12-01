<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnrollmentRequest;
use App\Models\Enrollment;
use App\Models\Trainee;
use App\Models\TradeCourse;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class EnrollmentController extends Controller
{
    public function index(): Response
    {
        $enrollments = Enrollment::with([
            'trainee',
            'tradeCourse',
            'certification',
        ])
            ->latest()
            ->paginate(10);

        return Inertia::render('enrollments/index', compact('enrollments'));
    }

    public function create(): Response
    {
        return Inertia::render('enrollments/create', [
            'trainees' => Trainee::orderBy('trainee_name')->get(),
            'courses' => TradeCourse::orderBy('course_name')->get(),
        ]);
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        Enrollment::create($request->validated());

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment created successfully.');
    }
}
