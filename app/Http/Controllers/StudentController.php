<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Internship;
use App\Services\MatchingService;

class StudentController extends Controller
{
    public function dashboard(MatchingService $matcher)
{
    $user = Auth::user()->load('studentProfile', 'skills');
    $hasProfile = $user->studentProfile !== null;

    $recommendedJobs = collect(); // Empty collection by default

    if ($hasProfile) {
        // Fetch all active jobs, including the company details and required skills
        $activeJobs = Internship::with(['recruiter.companyProfile', 'skills'])->where('status', 'active')->get();

        // Run the algorithm on every job
        $activeJobs->each(function ($job) use ($user, $matcher) {
            $job->match_score = $matcher->calculateScore($user, $job);
        });

        // Sort by the highest score, and drop the 0% dealbreakers so the feed stays relevant
        $recommendedJobs = $activeJobs->filter(function ($job) {
            return $job->match_score > 0;
        })->sortByDesc('match_score')->values();
    }

    return view('student.dashboard', compact('user', 'hasProfile', 'recommendedJobs'));
}
}
