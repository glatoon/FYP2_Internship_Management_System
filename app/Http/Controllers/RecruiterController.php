<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RecruiterController extends Controller
{
    public function dashboard()
    {
        // Load the user and their company profile
        $user = Auth::user()->load('companyProfile');

        // Boolean check: Does the company profile exist?
        $hasProfile = $user->companyProfile !== null;

        return view('recruiter.dashboard', compact('user', 'hasProfile'));
    }
}
