<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Profile | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="#" class="logo">Intern-ship</a>
    <div class="nav-links">
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>

<div class="profile-container">
    <h2>Complete Your Student Profile</h2>
    <p style="color: var(--secondary); margin-bottom: 2rem;">You must complete your profile to access the matching dashboard.</p>

    @if ($errors->any())
        <div class="error-list">
            <ul style="margin:0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('student.profile.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>University</label>
            <input type="text" name="university" class="form-control" placeholder="e.g., UOW Malaysia Glenmarie campus" value="{{ old('university') }}" required>
        </div>

        <div style="display: flex; gap: 1rem;">
            <div class="form-group" style="flex: 1;">
                <label>Current CGPA</label>
                <input type="number" name="cgpa" class="form-control" step="0.01" min="0" max="4.00" placeholder="3.50" value="{{ old('cgpa') }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Expected Graduation</label>
                <input type="date" name="graduation_date" class="form-control" value="{{ old('graduation_date') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Short Bio (Pitch yourself to recruiters)</label>
            <textarea name="bio" class="form-control" placeholder="I am a software engineering student passionate about..." required>{{ old('bio') }}</textarea>
        </div>

        <div class="form-group">
            <label>Other Skills (Optional)</label>
            <p style="font-size: 0.85rem; color: var(--secondary); margin-top: -5px; margin-bottom: 10px;">List any niche skills or languages separated by commas. (e.g., Fluent in Mandarin, Adobe Premiere)</p>
            <input type="text" name="other_skills" class="form-control" placeholder="Any other skills?" value="{{ old('other_skills') }}">
        </div>

        <div class="form-group">
            <label>Select Your Skills (Required for Matching)</label>
            <p style="font-size: 0.85rem; color: var(--secondary); margin-top: -5px; margin-bottom: 10px;">Click the tags that apply to you. The algorithm uses these to find your jobs.</p>
            <div class="skills-container">
                @foreach($skills as $skill)
                    <div class="skill-tag">
                        <input type="checkbox" name="skills[]" id="skill_{{ $skill->id }}" value="{{ $skill->id }}">
                        <label for="skill_{{ $skill->id }}">{{ $skill->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label>Upload Resume (PDF Only, Max 2MB)</label>
            <input type="file" name="resume" class="form-control" accept="application/pdf">
        </div>

        <button type="submit" class="btn-submit">Save Profile & Go To Dashboard</button>
    </form>
</div>

</body>
</html>
