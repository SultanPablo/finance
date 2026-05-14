<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\ProfileController as BaseProfileController;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends BaseProfileController
{
    public function edit(Request $request): Response
    {
        return Inertia::render('Staff/Profile', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }
}
