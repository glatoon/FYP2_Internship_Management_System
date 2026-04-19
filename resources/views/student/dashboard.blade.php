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
                            <div class="stat-number">{{ $stats['applied'] }}</div>
                            <div class="stat-label">Applied</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number" style="color: #1d4ed8;">{{ $stats['shortlisted'] }}</div>
                            <div class="stat-label">Shortlisted</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number" style="color: #b91c1c;">{{ $stats['rejected'] }}</div>
                            <div class="stat-label">Rejected</div>
                        </div>
                    </div>



                    <div style="margin-top: 2rem; padding: 1rem; background: #eff6ff; border-radius: 8px; border-left: 4px solid var(--primary);">
                        <p style="margin: 0; font-size: 0.9rem; color: var(--dark);">
                            @if($myApplications->isNotEmpty())
                        <div style="margin-top: 1.5rem;">
                            <h4 style="margin-bottom: 0.5rem; font-size: 0.95rem;">Recent Activity</h4>
                            <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                                @foreach($myApplications->take(3) as $app)
                                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                                        <div>
                                            <div style="font-weight: bold; font-size: 0.85rem; color: var(--dark);">{{ $app->internship->title }}</div>
                                            <div style="font-size: 0.75rem; color: var(--secondary);">{{ $app->internship->recruiter->companyProfile->company_name }}</div>
                                        </div>
                                        @php
                                            $statusStyles = [
                                                'pending' => 'background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;',
                                                'shortlisted' => 'background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;',
                                                'rejected' => 'background: #fef2f2; color: #991b1b; border: 1px solid #fecaca;',
                                                'accepted' => 'background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;'
                                            ];
                                        @endphp
                                        <span style="padding: 0.25rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: bold; text-transform: capitalize; {{ $statusStyles[$app->status] }}">
                                            {{ $app->status }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                            <strong>Tip:</strong> Keep your tags updated. Recruiters frequently search for <em>Laravel</em> and <em>React</em> skills in the Shah Alam area.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @if($hasProfile)
            <form action="{{ route('student.dashboard') }}" method="GET" style="display: flex; gap: 1rem; margin-bottom: 2rem; background: white; padding: 1.5rem; border-radius: 8px; border: 1px solid #e2e8f0; align-items: flex-end; flex-wrap: wrap;">
                <div style="flex: 2; min-width: 250px;">
                    <label style="display: block; font-size: 0.85rem; color: var(--secondary); margin-bottom: 0.5rem; font-weight: bold;">Search Role or Company</label>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="e.g. Laravel Developer" class="form-control" style="margin: 0; width: 100%;">
                </div>
                <div style="flex: 1; min-width: 150px;">
                    <label style="display: block; font-size: 0.85rem; color: var(--secondary); margin-bottom: 0.5rem; font-weight: bold;">Location</label>
                    <input type="text" name="location" value="{{ request('location') }}" placeholder="e.g. Shah Alam" class="form-control" style="margin: 0; width: 100%;">
                </div>
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn-primary" style="margin: 0; height: 42px; padding: 0 1.5rem;">Search</button>
                    @if(request()->filled('keyword') || request()->filled('location'))
                        <a href="{{ route('student.dashboard') }}" class="btn-primary" style="background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; height: 42px; display: inline-flex; align-items: center; padding: 0 1.5rem; text-decoration: none; box-sizing: border-box;">Clear</a>
                    @endif
                </div>
            </form>
        @endif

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
