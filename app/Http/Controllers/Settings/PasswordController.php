<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\UpdatePasswordRequest;
use App\Services\PasswordService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class PasswordController extends Controller
{
    protected PasswordService $service;

    public function __construct(PasswordService $service)
    {
        $this->service = $service;
    }

    public function edit(): Response
    {
        return Inertia::render('settings/password');
    }

    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $this->service->updatePassword($request->user(), $validated['password']);

        return back()->with('status', 'password-updated');
    }
}
