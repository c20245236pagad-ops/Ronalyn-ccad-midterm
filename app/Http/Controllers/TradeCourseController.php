<?php

namespace App\Http\Controllers;

use App\Models\TradeCourse;
use App\Models\Instructor;
<<<<<<< HEAD

use App\Services\TradeCourseService;

use App\Http\Requests\StoreTradeCourseRequest;
use App\Http\Requests\UpdateTradeCourseRequest;

use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class TradeCourseController extends Controller
{
    protected TradeCourseService $service;

    public function __construct(TradeCourseService $service)
=======
use App\Http\Requests\StoreTradeCourseRequest;
use App\Http\Requests\UpdateTradeCourseRequest;
use App\Services\TradeSchoolService;

class TradeCourseController extends Controller
{
    protected $service;

    public function __construct(TradeSchoolService $service)
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        $this->service = $service;
    }

<<<<<<< HEAD
    public function index(): Response
    {
        $courses = TradeCourse::with([
            'instructor',
            'enrollments.trainee',
        ])
            ->latest()
            ->paginate(10);

        return Inertia::render('trade-courses/index', compact('courses'));
    }


    public function create(): Response
    {
        $instructors = Instructor::orderBy('instructor_name')
            ->get();

        return Inertia::render('trade-courses/create', compact('instructors'));
    }

    public function edit(TradeCourse $tradeCourse): Response
    {
        $instructors = Instructor::orderBy('instructor_name')->get();

        return Inertia::render('trade-courses/edit', [
            'course' => $tradeCourse,
            'instructors' => $instructors,
        ]);
    }


    public function store(
        StoreTradeCourseRequest $request
    ): RedirectResponse {

=======
    // Display all trade courses
    public function index()
    {
        $courses = TradeCourse::with([
            'instructor',
            'enrollments.trainee'
        ])->paginate(10);

        return view('trade_courses.index', compact('courses'));
    }

    // Show create form
    public function create()
    {
        $instructors = Instructor::all();

        return view(
            'trade_courses.create',
            compact('instructors')
        );
    }

    // Store a new trade course
    public function store(StoreTradeCourseRequest $request)
    {
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
        $this->service->createTradeCourse(
            $request->validated()
        );

        return redirect()
            ->route('trade-courses.index')
<<<<<<< HEAD
            ->with('success', 'Trade course created successfully.');
    }


    public function update(
        UpdateTradeCourseRequest $request,
        $id
    ): RedirectResponse {

        $this->service->updateTradeCourse(
            (int) $id,
=======
            ->with('success', 'Trade course created successfully!');
    }

    // Update an existing trade course
    public function update(
        UpdateTradeCourseRequest $request,
        $id
    ) {
        $this->service->updateTradeCourse(
            $id,
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
            $request->validated()
        );

        return redirect()
            ->route('trade-courses.index')
<<<<<<< HEAD
            ->with('success', 'Trade course updated successfully.');
=======
            ->with('success', 'Trade course updated successfully!');
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    }
}
