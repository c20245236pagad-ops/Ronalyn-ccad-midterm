<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\Enrollment;
use App\Models\TradeCourse;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class EnrollmentController extends Controller
{
    public function __construct(
        private readonly EnrollmentService $service,
    ) {}

    public function index(): Response
    {
        $enrollments = $this->service->getAllEnrollments();

        return Inertia::render('enrollments/index', compact('enrollments'));
    }

    public function create(): Response
    {
        return Inertia::render('enrollments/create', [
            'courses' => TradeCourse::orderBy('course_name')->get(),
        ]);
    }

    public function edit(Enrollment $enrollment): Response
    {
        return Inertia::render('enrollments/edit', [
            'enrollment' => $enrollment->load(['trainee', 'tradeCourse']),
        ]);
    }

    public function store(StoreEnrollmentRequest $request): RedirectResponse
    {
        $this->service->createEnrollment($request->validated());

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Enrollment created successfully.');
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment): RedirectResponse
    {
        $this->service->updateEnrollment($enrollment->id, $request->validated());

        return redirect()
            ->route('enrollments.index')
            ->with('success', 'Assessment score recorded successfully.');
    }
}
