<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Profile Setup | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="#" class="logo">Intern-ship (Recruiter Portal)</a>
    <div class="nav-links">
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>

<div class="profile-container">
    <h2>Verify Your Company</h2>
    <p style="color: var(--secondary); margin-bottom: 2rem;">You must register your company details before posting internship opportunities to students.</p>

    @if ($errors->any())
        <div class="error-list">
            <ul style="margin:0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('recruiter.profile.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Registered Company Name</label>
            <input type="text" name="company_name" class="form-control" placeholder="e.g., Intekma Sdn Bhd" value="{{ old('company_name') }}" required>
        </div>

        <div style="display: flex; gap: 1rem;">
            <div class="form-group" style="flex: 1;">
                <label>Business Registration No. (SSM)</label>
                <input type="text" name="registration_number" class="form-control" placeholder="e.g., 1234567-X" value="{{ old('registration_number') }}" required>
            </div>
            <div class="form-group" style="flex: 1;">
                <label>Industry</label>
                <input type="text" name="industry" class="form-control" placeholder="e.g., Software Development, FinTech" value="{{ old('industry') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>Company Address</label>
            <textarea name="address" class="form-control" placeholder="Full HQ address..." required>{{ old('address') }}</textarea>
        </div>

        <div class="form-group">
            <label>Website URL (Optional)</label>
            <input type="url" name="website" class="form-control" placeholder="https://www.yourcompany.com" value="{{ old('website') }}">
        </div>

        <div class="form-group" style="margin-top: 1.5rem;">
            <label>Company Logo (Optional, Image Only)</label>
            <input type="file" name="logo" class="form-control" accept="image/png, image/jpeg">
        </div>

        <button type="submit" class="btn-submit">Register Company Profile</button>
    </form>
</div>

</body>
</html>
