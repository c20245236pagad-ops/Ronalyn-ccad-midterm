<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInstructorRequest;
use App\Services\InstructorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InstructorController extends Controller
{
    public function __construct(
        private readonly InstructorService $service,
    )
    {
    }

    public function create(): View
    {
        return view('instructors.create');
    }

    public function store(StoreInstructorRequest $request): RedirectResponse
    {
        $this->service->createInstructor(
            $request->validated()
        );

        return redirect()
            ->route('instructors.create')
            ->with('success', 'Instructor created successfully!');
    }
}
