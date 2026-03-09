<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Auth;

class CompanyProfileController extends Controller
{
    // 1. Show the Form
    public function create()
    {
        return view('recruiter.profile');
    }

    // 2. Save the Form
    public function store(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'registration_number' => 'required|string|max:50', // E.g., SSM Number
            'industry' => 'required|string|max:100',
            'address' => 'required|string',
            'website' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Images only
        ]);

        $user = Auth::user();

        // Handle Logo Upload
        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('company_logos', 'public');
        }

        CompanyProfile::create([
            'user_id' => $user->id,
            'company_name' => $request->company_name,
            'registration_number' => $request->registration_number,
            'industry' => $request->industry,
            'address' => $request->address,
            'website' => $request->website,
            'logo_path' => $logoPath,
        ]);

        // We will build the recruiter dashboard next, for now redirect to home or a placeholder
        return redirect()->route('recruiter.dashboard')->with('success', 'Company Profile created!');
    }
}
