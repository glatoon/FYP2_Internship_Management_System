<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Internship;
use App\Models\Skill;
use Illuminate\Support\Facades\Auth;
use App\Services\MatchingService;

class InternshipController extends Controller
{
    // 1. Show the Form
    public function create()
    {
        // Must check if they actually set up their company profile first
        if (!Auth::user()->companyProfile) {
            return redirect()->route('recruiter.dashboard')->withErrors('You must complete your company profile before posting a job.');
        }

        $skills = Skill::all();
        return view('recruiter.internships.create', compact('skills'));
    }

    // 2. Save the Job and the Pivot Data
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'duration' => 'required|string|max:100', // e.g., '3 Months'
            'allowance' => 'nullable|numeric|min:0', // e.g., 800.00
            'skills' => 'required|array', // Must select at least one skill
            'skills.*' => 'exists:skills,id',
            'mandatory_skills' => 'nullable|array', // Which of those selected are mandatory?
            'mandatory_skills.*' => 'exists:skills,id',
        ]);

        // Create the Core Job Record
        $internship = Internship::create([
            'recruiter_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'duration' => $request->duration,
            'allowance' => $request->allowance,
            'status' => 'active',
        ]);

        // Map the Skills to the Pivot Table with the 'is_mandatory' boolean
        $syncData = [];
        $mandatorySkills = $request->input('mandatory_skills', []); // Default to empty array if none checked

        foreach ($request->skills as $skillId) {
            // If the skill ID exists in the mandatory_skills array, set the pivot column to TRUE
            $syncData[$skillId] = [
                'is_mandatory' => in_array($skillId, $mandatorySkills)
            ];
        }

        // Sync attaches them all to the database in one query
        $internship->skills()->sync($syncData);

        return redirect()->route('recruiter.dashboard')->with('success', 'Internship posted successfully!');
    }

    // 3. Show Job Details to the Student
    public function show(Internship $internship, MatchingService $matcher)
    {
        $internship->load('recruiter.companyProfile', 'skills');
        $user = Auth::user()->load('skills');

        // Calculate the score in real-time for the details page
        $matchScore = $matcher->calculateScore($user, $internship);

        // Check if the student has already applied to prevent double-submissions
        $hasApplied = \App\Models\Application::where('student_id', $user->id)
            ->where('internship_id', $internship->id)
            ->exists();

        return view('student.internships.show', compact('internship', 'matchScore', 'hasApplied'));
    }

    // 4. View Applicants (The ATS)
    public function applicants(Internship $internship)
    {
        // Security check: Make sure a recruiter can't view someone else's job applicants
        if ($internship->recruiter_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        // Load the applications, the student profiles, and their skills, sorted by highest match score
        $applications = $internship->applications()
            ->with(['student.studentProfile', 'student.skills'])
            ->orderBy('match_score', 'desc')
            ->get();

        return view('recruiter.internships.applicants', compact('internship', 'applications'));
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
