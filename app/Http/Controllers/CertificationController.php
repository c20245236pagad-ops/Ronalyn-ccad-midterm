<?php

namespace App\Http\Controllers;

use App\Models\Certification;
use App\Models\Enrollment;
<<<<<<< HEAD
use App\Services\CertificationService;
use App\Http\Requests\StoreCertificationRequest;
use App\Http\Requests\UpdateCertificationRequest;
use Inertia\Inertia;
use Inertia\Response;

class CertificationController extends Controller
{
    protected CertificationService $service;

    public function __construct(CertificationService $service)
=======
use App\Http\Requests\StoreCertificationRequest;
use App\Http\Requests\UpdateCertificationRequest;
use App\Services\TradeSchoolService;

class CertificationController extends Controller
{
    protected $service;

    public function __construct(TradeSchoolService $service)
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        $this->service = $service;
    }

<<<<<<< HEAD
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
            ->get();

        return Inertia::render('certifications/create', compact('enrollments'));
=======
    // Display all certifications
    public function index()
    {
        $certifications = Certification::with([
            'enrollment.trainee',
            'enrollment.tradeCourse'
        ])->paginate(10);

        return view(
            'certifications.index',
            compact('certifications')
        );
    }

    // Show create form
    public function create()
    {
        $enrollments = Enrollment::with([
            'trainee',
            'tradeCourse'
        ])->get();

        return view(
            'certifications.create',
            compact('enrollments')
        );
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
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

<<<<<<< HEAD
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

=======
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    // Update certification
    public function update(
        UpdateCertificationRequest $request,
        $id
    ) {
<<<<<<< HEAD
        $certification = Certification::findOrFail($id);

        $this->service->updateCertification(
            $certification,
=======
        $this->service->updateCertification(
            $id,
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
            $request->validated()
        );

        return redirect()
            ->route('certifications.index')
            ->with('success', 'Certification updated successfully!');
    }
}
