<?php

namespace App\Http\Controllers;

use App\Actions\Users\UpdateProfileAction;
use App\Http\Requests\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile', ['user' => $request->user()]);
    }

    public function update(
        UpdateProfileRequest $request,
        UpdateProfileAction $updateProfile,
    ): RedirectResponse {
        $updateProfile($request->user(), $request->toDto());

        return back()->with('status', 'Hemos guardado tus datos.');
    }
}
