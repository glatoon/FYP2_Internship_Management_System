<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recruiter Dashboard | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

    <nav class="navbar">
        <a href="#" class="logo">Intern-ship (Recruiter Portal)</a>
        <div class="nav-links">
            <span>{{ $user->name }}</span>
            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="dashboard-container">

        @if (session('success'))
            <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #bbf7d0;">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="locked-wrapper">
            @if(!$hasProfile)
                <div class="overlay-box">
                    <h2 style="margin-top: 0;">Company Profile Incomplete</h2>
                    <p style="color: var(--secondary); margin-bottom: 1.5rem;">
                        You must verify your company identity and SSM registration before you can post internship opportunities.
                    </p>
                    <a href="{{ route('recruiter.profile.create') }}" class="btn-primary">Verify Company</a>
                </div>
            @endif

            <div class="dashboard-grid {{ !$hasProfile ? 'blur-effect' : '' }}">

                <div class="card">
                    <div class="profile-header">
                        <div class="avatar-large" style="background: var(--dark);">
                            {{ substr($user->name, 0, 1) }}
                        </div>
                        <div class="profile-title">
                            <h3>{{ $hasProfile ? $user->companyProfile->company_name : 'Pending Company' }}</h3>
                            <p>Recruiter Account</p>
                            @if($hasProfile && $isVerified)
                                <span class="tag" style="background: #dcfce7; color: #166534; margin-top: 5px;">Verified ✓</span>
                            @elseif($hasProfile && !$isVerified)
                                <span class="tag" style="background: #fef3c7; color: #92400e; margin-top: 5px;">Pending Admin Approval</span>
                            @endif
                        </div>
                    </div>

                    @if($hasProfile)
                        <p><strong>SSM Number:</strong> {{ $user->companyProfile->registration_number }}</p>
                        <p><strong>Industry:</strong> {{ $user->companyProfile->industry }}</p>
                        <p><strong>HQ Address:</strong> {{ $user->companyProfile->address }}</p>
                        @if($user->companyProfile->website)
                            <p><strong>Website:</strong> <a href="{{ $user->companyProfile->website }}" target="_blank" style="color: var(--primary);">Visit Site</a></p>
                        @endif
                    @else
                        <p><strong>SSM Number:</strong> ---------</p>
                        <p><strong>Industry:</strong> ---------</p>
                        <p><strong>HQ Address:</strong> ---------</p>
                    @endif
                </div>

                <div class="card">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding-bottom: 0.75rem; margin-bottom: 1rem;">
                        <h3 style="border: none; padding: 0; margin: 0;">Recruitment Overview</h3>
                        @if($hasProfile && $isVerified)
                            <a href="{{ route('recruiter.internships.create') }}" class="btn-primary" style="padding: 0.5rem 1rem; font-size: 0.9rem;">+ Post Internship</a>
                        @endif
                    </div>

                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-number">{{ $totalPostings ?? 0 }}</div>
                            <div class="stat-label">Active Postings</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">{{ $totalApplicants ?? 0 }}</div>
                            <div class="stat-label">Total Applicants</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number">{{ $pendingReviews ?? 0 }}</div>
                            <div class="stat-label">Pending Reviews</div>
                        </div>
                    </div>
                </div>

            </div>
        </div> <h2 class="section-title">Your Active Internships</h2>

        <div class="job-grid">

            @if(!$hasProfile)
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; background: #f8fafc; border: 2px dashed #cbd5e1; box-shadow: none;">
                    <h3 style="color: var(--secondary); border: none;">Postings Locked</h3>
                    <p style="color: var(--secondary);">Verify your company to start recruiting.</p>
                </div>
            @elseif(!$isVerified)
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; background: #fffbeb; border: 2px dashed #fcd34d; box-shadow: none;">
                    <h3 style="color: #b45309; border: none; margin-bottom: 0.5rem;">Pending Admin Verification</h3>
                    <p style="color: #92400e; margin-bottom: 0;">Your company details have been submitted. You will be able to post internships once the System Administrator verifies your SSM number.</p>
                </div>
            @elseif($internships->isEmpty())
                <div class="card" style="grid-column: 1 / -1; text-align: center; padding: 3rem 1rem; background: #f8fafc; border: 2px dashed #cbd5e1; box-shadow: none;">
                    <h3 style="color: var(--dark); border: none; margin-bottom: 0.5rem;">No Active Postings</h3>
                    <p style="color: var(--secondary); margin-bottom: 1.5rem;">You haven't posted any internship opportunities yet.</p>
                    <a href="{{ route('recruiter.internships.create') }}" class="btn-primary">+ Create Your First Post</a>
                </div>
            @else
                @foreach($internships as $job)
                    <div class="job-card">
                        <div>
                            <div class="job-header">
                                <div class="job-titles" style="flex: 1;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                        <h4 style="margin-top: 0;">{{ $job->title }}</h4>
                                        <span class="tag" style="background: {{ $job->status === 'active' ? '#dcfce7' : '#f1f5f9' }}; color: {{ $job->status === 'active' ? '#166534' : '#475569' }}; border: 1px solid {{ $job->status === 'active' ? '#bbf7d0' : '#cbd5e1' }};">
                                            {{ ucfirst($job->status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="job-meta">
                                <span>📍 {{ $job->location }}</span>
                                <span style="font-weight: bold; color: var(--primary);">👥 {{ $job->applications_count }} Applicants</span>
                            </div>
                        </div>

                        <div style="margin-top: 1.5rem; display: flex; gap: 0.5rem;">
                            <a href="{{ route('recruiter.internships.applicants', $job->id) }}" class="btn-primary" style="flex: 1; text-align: center; box-sizing: border-box;">View Applicants</a>

                            <form action="{{ route('recruiter.internships.toggle', $job->id) }}" method="POST" style="flex: 1;">
                                @csrf
                                @method('PATCH')
                                @if($job->status === 'active')
                                    <button type="submit" class="btn-primary" style="width: 100%; background: #fff; color: #dc2626; border: 1px solid #dc2626;">Close Job</button>
                                @else
                                    <button type="submit" class="btn-primary" style="width: 100%; background: #16a34a; border-color: #15803d;">Reopen Job</button>
                                @endif
                            </form>
                        </div>

                    </div>
                @endforeach
            @endif

        </div>
    </div>
</body>
</html>
