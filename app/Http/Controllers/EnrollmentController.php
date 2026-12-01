<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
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
=======
use App\Models\Enrollment;
use App\Models\Trainee;
use App\Models\TradeCourse;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Services\TradeSchoolService;

class EnrollmentController extends Controller
{
    protected $service;

    public function __construct(TradeSchoolService $service)
    {
        $this->service = $service;
    }

    // Display all enrollments
    public function index()
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        $enrollments = Enrollment::with([
            'trainee',
            'tradeCourse',
<<<<<<< HEAD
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
=======
            'certification'
        ])->paginate(10);

        return view(
            'enrollments.index',
            compact('enrollments')
        );
    }

    // Display enrollment creation form
    public function create()
    {
        $trainees = Trainee::all();

        $courses = TradeCourse::all();

        return view(
            'enrollments.create',
            compact('trainees', 'courses')
        );
    }

    // Store new enrollment
    public function store(StoreEnrollmentRequest $request)
    {
        $this->service->createEnrollment(
            $request->validated()
        );

        return redirect()
            ->route('enrollments.index')
            ->with(
                'success',
                'Enrollment created successfully!'
            );
    }

    // Update existing enrollment
    public function update(
        UpdateEnrollmentRequest $request,
        $id
    ) {
        $this->service->updateEnrollment(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('enrollments.index')
            ->with(
                'success',
                'Enrollment updated successfully!'
            );
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    }
}
