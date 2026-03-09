<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ route('student.dashboard') }}" class="logo">Intern-ship</a>
    <div class="nav-links">
        <a href="{{ route('student.dashboard') }}">Back to Dashboard</a>
    </div>
</nav>

<div class="profile-container">
    <h2>Edit Your Student Profile</h2>

    @if ($errors->any())
        <div class="error-list">
            <ul style="margin:0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT') <div class="form-group">
            <label>University</label>
            <input type="text" name="university" class="form-control" value="{{ old('university', $user->studentProfile->university) }}" required>
        </div>

        <div style="display: flex; gap: 1rem;">
            <div class="form-group" style="flex: 1;">
                <label>Current CGPA</label>
                <input type="number" name="cgpa" class="form-control" step="0.01" min="0" max="4.00" value="{{ old('cgpa', $user->studentProfile->cgpa) }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Expected Graduation</label>
                <input type="date" name="graduation_date" class="form-control" value="{{ old('graduation_date', $user->studentProfile->graduation_date) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Short Bio</label>
            <textarea name="bio" class="form-control" required>{{ old('bio', $user->studentProfile->bio) }}</textarea>
        </div>

        <div class="form-group">
            <label>Other Skills (Optional)</label>
            <p style="font-size: 0.85rem; color: var(--secondary); margin-top: -5px; margin-bottom: 10px;">List any niche skills or languages separated by commas.</p>
            <input type="text" name="other_skills" class="form-control" value="{{ old('other_skills', $user->studentProfile->other_skills) }}">
        </div>

        <div class="form-group">
            <label>Update Your Skills</label>
            <div class="skills-container">
                @foreach($skills as $skill)
                    <div class="skill-tag">
                        <input type="checkbox" name="skills[]" id="skill_{{ $skill->id }}" value="{{ $skill->id }}"
                            {{ in_array($skill->id, $userSkillIds) ? 'checked' : '' }}>
                        <label for="skill_{{ $skill->id }}">{{ $skill->name }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label>Update Resume (Leave blank to keep current PDF)</label>
            <input type="file" name="resume" class="form-control" accept="application/pdf">
        </div>

        <button type="submit" class="btn-submit">Update Profile</button>
    </form>
</div>

</body>
</html>
