<?php

namespace App\Http\Controllers;

use App\Models\TradeCourse;
use App\Models\Instructor;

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
    {
        $this->service = $service;
    }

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

        $this->service->createTradeCourse(
            $request->validated()
        );

        return redirect()
            ->route('trade-courses.index')
            ->with('success', 'Trade course created successfully.');
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(
        UpdateTradeCourseRequest $request,
        $id
    ): RedirectResponse {

        $this->service->updateTradeCourse(
            (int) $id,
            $request->validated()
        );

        return redirect()
            ->route('trade-courses.index')
            ->with('success', 'Trade course updated successfully.');
    }
}
