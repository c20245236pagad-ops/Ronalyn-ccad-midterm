<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificationRequest;
use App\Http\Requests\UpdateCertificationRequest;
use App\Models\Certification;
use App\Models\Enrollment;
use App\Services\CertificationService;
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
        $certifications = Certification::query()
            ->select(['id', 'enrollment_id', 'cert_number', 'issue_date', 'cert_status'])
            ->with([
                'enrollment:id,trainee_id,trade_course_id',
                'enrollment.trainee:id,trainee_name',
                'enrollment.tradeCourse:id,course_name',
            ])
            ->latest()
            ->paginate(10);

        return Inertia::render('certifications/index', compact('certifications'));
    }

    // Show certification form
    public function create(): Response
    {
        $enrollments = Enrollment::query()
            ->select(['id', 'trainee_id', 'trade_course_id', 'assessment_score'])
            ->with([
                'trainee:id,trainee_name',
                'tradeCourse:id,course_name,passing_grade',
            ])
            ->whereDoesntHave('certification')
            ->whereNotNull('assessment_score')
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
        $certification = Certification::query()
            ->select(['id', 'enrollment_id'])
            ->findOrFail($id);

        $enrollments = Enrollment::query()
            ->select(['id', 'trainee_id', 'trade_course_id', 'assessment_score'])
            ->with([
                'trainee:id,trainee_name',
                'tradeCourse:id,course_name',
            ])
            ->get();

        return Inertia::render('certifications/edit', compact('certification', 'enrollments'));
    }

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
