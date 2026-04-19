<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CompanyProfile;
use App\Models\Internship;

class AdminController extends Controller
{
    // 1. The Admin Dashboard
    public function index()
    {
        $stats = [
            'total_students' => User::where('role', 'student')->count(),
            'total_recruiters' => User::where('role', 'recruiter')->count(),
            'active_internships' => Internship::where('status', 'active')->count(),
        ];

        $pendingCompanies = CompanyProfile::with('user')
            ->where('is_verified', false)
            ->orderBy('created_at', 'asc')
            ->get();

        // Fetch all users (except the admin), sorted by newest first
        $allUsers = User::where('role', '!=', 'admin')->orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('stats', 'pendingCompanies', 'allUsers'));
    }

    // 2. The Verification Action
    public function verifyCompany(Request $request, CompanyProfile $company)
    {
        $company->update([
            'is_verified' => true
        ]);

        return back()->with('success', $company->company_name . ' has been officially verified.');
    }

    // 3. The Kill Switch (Delete User)
    public function destroyUser(User $user)
    {
        // Safety check: Prevent the admin from accidentally deleting themselves
        if ($user->role === 'admin') {
            abort(403, 'Cannot delete an admin account.');
        }

        $name = $user->name;
        $user->delete(); // This deletes the user (and cascades to their profiles/jobs if your DB is set up for it)

        return back()->with('success', 'User ' . $name . ' has been permanently removed from the system.');
    }
}
