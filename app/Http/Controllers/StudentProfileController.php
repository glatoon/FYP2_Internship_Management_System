<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;
use App\Models\StudentProfile;
use Illuminate\Support\Facades\Auth;

class StudentProfileController extends Controller
{
    // 1. Show the Form
    public function create()
    {
        // Fetch all skills to display in the tag selector
        $skills = Skill::all();
        return view('student.profile', compact('skills'));
    }

    // 2. Save the Form
    public function store(Request $request)
    {
        // Validate the incoming data
        $request->validate([
            'university' => 'required|string|max:255',
            'cgpa' => 'required|numeric|min:0|max:4.00',
            'graduation_date' => 'required|date',
            'bio' => 'required|string',
            'skills' => 'required|array', // Must select at least one skill
            'skills.*' => 'exists:skills,id',
            'resume' => 'nullable|mimes:pdf|max:2048', // PDF only, max 2MB
            'other_skills' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();

        // Handle File Upload
        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        // Create the Profile
        StudentProfile::create([
            'user_id' => $user->id,
            'university' => $request->university,
            'cgpa' => $request->cgpa,
            'graduation_date' => $request->graduation_date,
            'bio' => $request->bio,
            'resume_path' => $resumePath,
            'other_skills' => $request->other_skills,
        ]);

        // Attach the Tags (Populates the skill_user pivot table)
        $user->skills()->sync($request->skills);

        return redirect()->route('student.dashboard')->with('success', 'Profile completed successfully!');
    }

    // 3. Show the Edit Form
    public function edit()
    {
        $user = Auth::user()->load('studentProfile', 'skills');

        // If they somehow try to edit a profile that doesn't exist, kick them to creation
        if (!$user->studentProfile) {
            return redirect()->route('student.profile.create');
        }

        $skills = Skill::all();
        // Pluck the IDs of the skills they already have so we can check the boxes
        $userSkillIds = $user->skills->pluck('id')->toArray();

        return view('student.profile_edit', compact('user', 'skills', 'userSkillIds'));
    }

    // 4. Save the Changes
    public function update(Request $request)
    {
        $request->validate([
            'university' => 'required|string|max:255',
            'cgpa' => 'required|numeric|min:0|max:4.00',
            'graduation_date' => 'required|date',
            'bio' => 'required|string',
            'skills' => 'required|array',
            'skills.*' => 'exists:skills,id',
            'resume' => 'nullable|mimes:pdf|max:2048',
            'other_skills' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $profile = $user->studentProfile;

        // Handle File Upload (Only if they uploaded a new one)
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
            $profile->resume_path = $resumePath;
        }

        // Update the textual data
        $profile->update([
            'university' => $request->university,
            'cgpa' => $request->cgpa,
            'graduation_date' => $request->graduation_date,
            'bio' => $request->bio,
            'other_skills' => $request->other_skills,
            // resume_path is only updated if a new file was uploaded above
        ]);

        // Sync updates the pivot table. It adds new tags and removes unchecked ones automatically.
        $user->skills()->sync($request->skills);

        return redirect()->route('student.dashboard')->with('success', 'Profile updated successfully!');
    }
}
