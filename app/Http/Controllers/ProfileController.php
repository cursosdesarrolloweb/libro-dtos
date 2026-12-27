<?php

namespace App\Http\Controllers;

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
    ): RedirectResponse {
        $request->user()->update($request->validated());

        return back()->with('status', 'Hemos guardado tus datos.');
    }
}
