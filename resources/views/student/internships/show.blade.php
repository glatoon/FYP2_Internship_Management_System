<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $internship->title }} | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ route('student.dashboard') }}" class="logo">Intern-ship</a>
    <div class="nav-links">
        <a href="{{ route('student.dashboard') }}">Back to Dashboard</a>
    </div>
</nav>

<div class="profile-container" style="max-width: 900px;">

    @if ($errors->any())
        <div class="error-list" style="margin-bottom: 2rem;">
            <ul style="margin:0; padding-left: 1.5rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="job-header" style="border-bottom: 2px solid #e2e8f0; padding-bottom: 1.5rem; margin-bottom: 2rem;">
        <div class="company-logo" style="width: 80px; height: 80px; font-size: 2rem;">
            {{ substr($internship->recruiter->companyProfile->company_name, 0, 2) }}
        </div>
        <div class="job-titles" style="flex: 1; margin-left: 1rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <h2 style="margin: 0; font-size: 1.8rem; color: var(--dark);">{{ $internship->title }}</h2>
                <span class="tag" style="background: {{ $matchScore >= 80 ? '#dcfce7' : '#fef08a' }}; color: {{ $matchScore >= 80 ? '#166534' : '#854d0e' }}; font-size: 1rem; padding: 0.5rem 1rem;">
                    {{ $matchScore }}% Match Score
                </span>
            </div>
            <p style="font-size: 1.1rem; color: var(--primary); font-weight: bold; margin-top: 0.5rem;">
                {{ $internship->recruiter->companyProfile->company_name }}
            </p>
            <div class="job-meta" style="margin-top: 1rem; border: none; padding: 0;">
                <span>📍 {{ $internship->location }}</span>
                <span>⏱️ {{ $internship->duration }}</span>
                @if($internship->allowance)
                    <span>💰 RM {{ $internship->allowance }} / month</span>
                @endif
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">

        <div>
            <h3 style="border-bottom: 1px solid #e2e8f0; padding-bottom: 0.5rem;">Job Description</h3>
            <div style="line-height: 1.6; color: #334155; white-space: pre-wrap;">{{ $internship->description }}</div>

            <h3 style="border-bottom: 1px solid #e2e8f0; padding-bottom: 0.5rem; margin-top: 2rem;">Required Skills</h3>
            <div style="margin-top: 1rem;">
                @foreach($internship->skills as $skill)
                    <span class="tag" style="{{ $skill->pivot->is_mandatory ? 'border-color: #ef4444; color: #ef4444; background: #fef2f2;' : '' }} font-size: 0.95rem;">
                        {{ $skill->name }} {{ $skill->pivot->is_mandatory ? '(Mandatory)' : '' }}
                    </span>
                @endforeach
            </div>
        </div>

        <div>
            <div class="card" style="background: #f8fafc; border: 1px solid #cbd5e1; box-shadow: none;">
                <h3 style="margin-top: 0; font-size: 1.1rem;">About the Company</h3>
                <p style="font-size: 0.9rem; color: var(--secondary); margin-bottom: 0.5rem;"><strong>Industry:</strong> {{ $internship->recruiter->companyProfile->industry }}</p>
                <p style="font-size: 0.9rem; color: var(--secondary); margin-bottom: 1.5rem;"><strong>HQ:</strong> {{ $internship->recruiter->companyProfile->address }}</p>

                <div style="border-top: 1px solid #cbd5e1; padding-top: 1.5rem;">
                    @if($hasApplied)
                        <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; text-align: center; font-weight: bold; border: 1px solid #bbf7d0;">
                            ✓ Application Submitted
                        </div>
                    @elseif($matchScore === 0)
                        <div style="background: #fef2f2; color: #991b1b; padding: 1rem; border-radius: 8px; text-align: center; font-size: 0.9rem; border: 1px solid #fecaca;">
                            You do not meet the mandatory requirements to apply.
                        </div>
                    @else
                        <form action="{{ route('student.applications.store', $internship->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-primary" style="width: 100%;">Submit Application</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>
