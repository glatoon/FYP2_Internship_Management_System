<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Internship;
use App\Models\Application;
use App\Services\MatchingService;

class StudentController extends Controller
{
    // Notice we added Request $request here
    public function dashboard(Request $request, MatchingService $matcher)
    {
        $user = Auth::user()->load('studentProfile', 'skills');
        $hasProfile = $user->studentProfile !== null;

        $recommendedJobs = collect();
        $myApplications = collect();
        $stats = ['applied' => 0, 'shortlisted' => 0, 'rejected' => 0];

        if ($hasProfile) {
            // 1. Fetch their actual applications and the related job data
            $myApplications = Application::with('internship.recruiter.companyProfile')
                ->where('student_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            // 2. Calculate the ATS stats
            $stats['applied'] = $myApplications->count();
            $stats['shortlisted'] = $myApplications->where('status', 'shortlisted')->count();
            $stats['rejected'] = $myApplications->where('status', 'rejected')->count();

            // 3. The Search & Filter Engine
            $query = Internship::with(['recruiter.companyProfile', 'skills'])->where('status', 'active');

            // Filter by Keyword (Job Title or Company Name)
            if ($request->filled('keyword')) {
                $keyword = $request->keyword;
                $query->where(function($q) use ($keyword) {
                    $q->where('title', 'like', '%' . $keyword . '%')
                    ->orWhereHas('recruiter.companyProfile', function($q2) use ($keyword) {
                        $q2->where('company_name', 'like', '%' . $keyword . '%');
                    });
                });
            }

            // Filter by Location
            if ($request->filled('location')) {
                $query->where('location', 'like', '%' . $request->location . '%');
            }

            $activeJobs = $query->get();

            // 4. The Matching Engine
            $activeJobs->each(function ($job) use ($user, $matcher) {
                $job->match_score = $matcher->calculateScore($user, $job);
            });

            // Sort by the highest score, and drop the 0% dealbreakers
            $recommendedJobs = $activeJobs->filter(function ($job) {
                return $job->match_score > 0;
            })->sortByDesc('match_score')->values();
        }

        return view('student.dashboard', compact('user', 'hasProfile', 'recommendedJobs', 'myApplications', 'stats'));
    }
}
