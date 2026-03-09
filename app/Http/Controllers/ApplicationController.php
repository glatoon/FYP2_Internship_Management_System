<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Internship;
use App\Models\Application;
use App\Services\MatchingService;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $request, Internship $internship, MatchingService $matcher)
    {
        $user = Auth::user();

        // 1. Prevent Double Application
        if (Application::where('student_id', $user->id)->where('internship_id', $internship->id)->exists()) {
            return back()->withErrors('You have already applied for this internship.');
        }

        // 2. Calculate the exact score at the moment of application
        $matchScore = $matcher->calculateScore($user, $internship);

        // 3. The Backend Dealbreaker Check
        if ($matchScore === 0) {
            return back()->withErrors('Application blocked: You do not meet the mandatory skill requirements for this role.');
        }

        // 4. Execute the Handshake
        Application::create([
            'student_id' => $user->id,
            'internship_id' => $internship->id,
            'match_score' => $matchScore,
            'status' => 'pending', // Starts in the recruiter's pending queue
        ]);

        return redirect()->route('student.dashboard')->with('success', 'Application successfully submitted!');
    }
}
