<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="#" class="logo">Intern-ship</a>
        <div class="nav-links">
            <span>{{ $user->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="dashboard-container">

        <div class="locked-wrapper">
            @if(!$hasProfile)
                <div class="overlay-box">
                    <h2 style="margin-top: 0;">Profile Incomplete</h2>
                    <p style="color: var(--secondary); margin-bottom: 1.5rem;">
                        Our algorithm cannot match you with internships until we know your skills. Set up your profile to unlock your personalized matches.
                    </p>
                    <a href="{{ route('student.profile.create') }}" class="btn-primary">Setup My Profile</a>
                </div>
            @endif

            <div class="dashboard-grid {{ !$hasProfile ? 'blur-effect' : '' }}">

                <div class="card">
                    <div class="profile-header">
                        <div class="avatar-large">{{ substr($user->name, 0, 1) }}</div>
                        <div class="profile-title">
                            <h3>{{ $user->name }}</h3>
                            <p>Student Profile</p>
                            @if($hasProfile)
                                <div style="margin-top: 0.5rem; font-size: 0.85rem; font-weight: 600;">Profile Strength: 85%</div>
                                <div class="progress-container"><div class="progress-bar"></div></div>
                                <a href="{{ route('student.profile.edit') }}" style="display: inline-block; margin-top: 10px; font-size: 0.85rem; color: var(--primary); font-weight: bold; text-decoration: none;">✏️ Edit Profile</a>
                            @endif
                        </div>
                    </div>

                    @if($hasProfile)
                        <p><strong>University:</strong> {{ $user->studentProfile->university }}</p>
                        <p><strong>CGPA:</strong> {{ $user->studentProfile->cgpa }}</p>

                        <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">My Skills</h4>
                        <div>
                            @foreach($user->skills as $skill)
                                <span class="tag">{{ $skill->name }}</span>
                            @endforeach
                        </div>

                        @if($user->studentProfile->other_skills)
                            <div style="margin-top: 1rem; border-top: 1px dashed #e2e8f0; padding-top: 1rem;">
                                <p style="margin: 0; font-size: 0.85rem; color: var(--secondary); font-weight: 600; text-transform: uppercase;">Additional Skills</p>
                                <p style="margin: 0.25rem 0 0 0; font-size: 0.95rem;">{{ $user->studentProfile->other_skills }}</p>
                            </div>
                        @endif
                    @else
                        <p><strong>University:</strong> ---------------------</p>
                        <p><strong>CGPA:</strong> ---</p>
                        <h4 style="margin-top: 1.5rem; margin-bottom: 0.5rem;">My Skills</h4>
                        <div>
                            <span class="tag">???</span>
                            <span class="tag">???</span>
                            <span class="tag">???</span>
                        </div>
                    @endif
                </div>

                <div class="card">
                    <h3>Application Overview</h3>
                    <p style="color: var(--secondary); font-size: 0.9rem;">Track your progress with recruiters.</p>

                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Applied</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Shortlisted</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">0</div>
                            <div class="stat-label">Rejected</div>
                        </div>
                    </div>

                    <div style="margin-top: 2rem; padding: 1rem; background: #eff6ff; border-radius: 8px; border-left: 4px solid var(--primary);">
                        <p style="margin: 0; font-size: 0.9rem; color: var(--dark);">
                            <strong>Tip:</strong> Keep your tags updated. Recruiters frequently search for <em>Laravel</em> and <em>React</em> skills in the Shah Alam area.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="section-title">Your Recommended Matches</h2>

        <div class="job-grid">

            @if(!$hasProfile)
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; background: #f8fafc;">
                    <h3 style="color: var(--secondary); border: none;">Feed Locked</h3>
                    <p style="color: var(--secondary);">Complete your profile to see your personalized internship matches.</p>
                </div>
            @elseif($recommendedJobs->isEmpty())
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; background: #f8fafc;">
                    <h3 style="color: var(--dark); border: none;">No Matches Found</h3>
                    <p style="color: var(--secondary);">We couldn't find any jobs matching your current skills. Try adding more tags to your profile.</p>
                </div>
            @else
                @foreach($recommendedJobs as $job)
                    <div class="job-card">
                        <div>
                            <div class="job-header">
                                <div class="company-logo">
                                    {{ substr($job->recruiter->companyProfile->company_name, 0, 2) }}
                                </div>
                                <div class="job-titles" style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                        <h4>{{ $job->title }}</h4>
                                        <span class="tag" style="background: {{ $job->match_score >= 80 ? '#dcfce7' : '#fef08a' }}; color: {{ $job->match_score >= 80 ? '#166534' : '#854d0e' }}; border: 1px solid {{ $job->match_score >= 80 ? '#bbf7d0' : '#fde047' }};">
                                            {{ $job->match_score }}% Match
                                        </span>
                                    </div>
                                    <p>{{ $job->recruiter->companyProfile->company_name }}</p>
                                </div>
                            </div>
                            <div class="job-meta">
                                <span>📍 {{ $job->location }}</span>
                                <span>⏱️ {{ $job->duration }}</span>
                                @if($job->allowance)
                                    <span>💰 RM {{ $job->allowance }}</span>
                                @endif
                            </div>
                            <div>
                                @foreach($job->skills as $skill)
                                    <span class="tag" style="{{ $skill->pivot->is_mandatory ? 'border-color: #ef4444;' : '' }}">
                                        {{ $skill->name }} {{ $skill->pivot->is_mandatory ? '*' : '' }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                        <div style="margin-top: 1.5rem;">
                            <a href="{{ route('student.internships.show', $job->id) }}" class="btn-apply">View & Apply</a>
                        </div>
                    </div>
                @endforeach
            @endif

        </div>

    </div> </body>
</html>
