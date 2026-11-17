<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Enrollment;
use App\Services\CertificationService;
use App\Http\Requests\StoreCertificationRequest;
use App\Http\Requests\UpdateCertificationRequest;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController extends Controller
{
    protected CertificationService $service;

    public function __construct(CertificationService $service)
    {
        $this->service = $service;
    }

    // Display certifications
    public function index(): Response
    {
        $certifications = Certification::with([
            'enrollment.trainee',
            'enrollment.tradeCourse.instructor'
        ])
        ->latest()
        ->paginate(10);

        return Inertia::render('certifications/index', compact('certifications'));
    }

    // Show certification form
    public function create(): Response
    {
        $enrollments = Enrollment::with(['trainee', 'tradeCourse'])
            ->whereDoesntHave('certification')
            ->get();

        return Inertia::render('certifications/create', compact('enrollments'));
    }

    // Store certification
    public function store(StoreCertificationRequest $request)
    {
        $this->service->createCertification(
            $request->validated()
        );

        return redirect()
            ->route('certifications.index')
            ->with('success', 'Certification processed successfully!');
    }

    // Show edit form
    public function edit($id)
    {
        $certification = Certification::with([
            'enrollment.trainee',
            'enrollment.tradeCourse'
        ])->findOrFail($id);

        $enrollments = Enrollment::with(['trainee', 'tradeCourse'])->get();

        return Inertia::render('certifications/edit', compact('certification', 'enrollments'));
    }

    // Update certification
    public function update(
        UpdateCertificationRequest $request,
        $id
    ) {
        $certification = Certification::findOrFail($id);

        $this->service->updateCertification(
            $certification,
            $request->validated()
        );

        return redirect()
            ->route('certifications.index')
            ->with('success', 'Certification updated successfully!');
    }
}
