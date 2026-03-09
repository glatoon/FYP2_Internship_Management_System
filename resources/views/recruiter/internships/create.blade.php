<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post an Internship | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ route('recruiter.dashboard') }}" class="logo">Intern-ship (Recruiter Portal)</a>
    <div class="nav-links">
        <a href="{{ route('recruiter.dashboard') }}">Back to Dashboard</a>
    </div>
</nav>

<div class="profile-container" style="max-width: 900px;">
    <h2>Post a New Internship</h2>
    <p style="color: var(--secondary); margin-bottom: 2rem;">Define the role and configure the algorithm's matching criteria.</p>

    @if ($errors->any())
        <div class="error-list">
            <ul style="margin:0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('recruiter.internships.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Job Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g., Junior Laravel Developer" value="{{ old('title') }}" required>
        </div>

        <div class="form-group">
            <label>Job Description & Responsibilities</label>
            <textarea name="description" class="form-control" style="min-height: 150px;" required>{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 1rem;">
            <div class="form-group" style="flex: 1;">
                <label>Location</label>
                <input type="text" name="location" class="form-control" placeholder="e.g., Shah Alam or Remote" value="{{ old('location') }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Duration</label>
                <input type="text" name="duration" class="form-control" placeholder="e.g., 3 Months" value="{{ old('duration') }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Monthly Allowance (RM) - Optional</label>
                <input type="number" name="allowance" class="form-control" step="10" min="0" placeholder="e.g., 800" value="{{ old('allowance') }}">
            </div>
        </div>

        <h3 style="margin-top: 2rem; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.5rem;">Algorithm Matching Criteria</h3>
        <p style="font-size: 0.9rem; color: var(--secondary);">Select the required skills. Check the "Mandatory" box if the student <strong>must</strong> have this skill to be considered a strong match.</p>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem; margin-bottom: 2rem;">
            @foreach($skills as $skill)
                <div style="background: #f8fafc; border: 1px solid #cbd5e1; padding: 1rem; border-radius: 8px;">

                    <label style="display: block; font-weight: bold; margin-bottom: 0.5rem; cursor: pointer;">
                        <input type="checkbox" name="skills[]" value="{{ $skill->id }}" style="margin-right: 8px; transform: scale(1.2);">
                        {{ $skill->name }}
                    </label>

                    <label style="display: block; font-size: 0.85rem; color: #ef4444; margin-left: 24px; cursor: pointer;">
                        <input type="checkbox" name="mandatory_skills[]" value="{{ $skill->id }}">
                        Must-Have (Mandatory)
                    </label>

                </div>
            @endforeach
        </div>

        <button type="submit" class="btn-submit">Publish Internship Posting</button>
    </form>
</div>

</body>
</html>
