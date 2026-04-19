<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Internship;
use App\Models\Application;

class RecruiterController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user()->load('companyProfile');
        $hasProfile = $user->companyProfile !== null;

        // Check if the admin has flipped the switch
        $isVerified = $hasProfile ? (bool) $user->companyProfile->is_verified : false;

        $internships = collect();
        $totalPostings = 0;
        $totalApplicants = 0;
        $pendingReviews = 0;

        if ($hasProfile && $isVerified) { // Only fetch stats if they are verified!
            $internships = Internship::withCount('applications')
                ->where('recruiter_id', $user->id)
                ->orderBy('created_at', 'desc')
                ->get();

            $totalPostings = $internships->count();
            $totalApplicants = $internships->sum('applications_count');

            $pendingReviews = Application::whereIn('internship_id', $internships->pluck('id'))
                ->where('status', 'pending')
                ->count();
        }

        return view('recruiter.dashboard', compact(
            'user', 'hasProfile', 'isVerified', 'internships', 'totalPostings', 'totalApplicants', 'pendingReviews'
        ));
    }

    // 5. Toggle Job Status (Active/Closed)
    public function toggleStatus(\App\Models\Internship $internship)
    {
        // Security: Ensure only the recruiter who owns the job can close it
        if ($internship->recruiter_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Flip the status
        $newStatus = $internship->status === 'active' ? 'closed' : 'active';
        $internship->update([
            'status' => $newStatus
        ]);

        $message = $newStatus === 'closed'
            ? "Job closed. It is now hidden from student search and recommendations."
            : "Job reactivated. Students can now apply again.";

        return back()->with('success', $message);
    }
}
