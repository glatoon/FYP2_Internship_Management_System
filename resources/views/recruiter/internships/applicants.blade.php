<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Applicants - {{ $internship->title }} | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

<nav class="navbar">
    <a href="{{ route('recruiter.dashboard') }}" class="logo">Intern-ship (Recruiter Portal)</a>
    <div class="nav-links">
        <a href="{{ route('recruiter.dashboard') }}">Back to Dashboard</a>
    </div>
</nav>

<div class="dashboard-container">
    <div style="display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #e2e8f0; padding-bottom: 1rem; margin-bottom: 2rem;">
        <div>
            <h2 style="margin: 0; font-size: 1.8rem;">Applicant Pipeline</h2>
            <p style="color: var(--primary); font-weight: bold; margin: 0.5rem 0 0 0;">{{ $internship->title }}</p>
        </div>
        <div style="font-size: 0.9rem; color: var(--secondary);">
            Total Applicants: <strong>{{ $applications->count() }}</strong>
        </div>
    </div>

    @if (session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #bbf7d0;">
            {{ session('success') }}
        </div>
    @endif

    @if($applications->isEmpty())
        <div class="card" style="text-align: center; padding: 3rem 1rem; background: #f8fafc; box-shadow: none; border: 1px solid #cbd5e1;">
            <h3 style="color: var(--dark); border: none;">No Applicants Yet</h3>
            <p style="color: var(--secondary);">Once students apply, they will appear here ranked by their match score.</p>
        </div>
    @else
        <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Student</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Match Score</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Skills & CGPA</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Status</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($applications as $application)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 1rem;">
                                <strong>{{ $application->student->name }}</strong>
                                <div style="font-size: 0.85rem; color: var(--secondary); margin-top: 0.25rem;">{{ $application->student->email }}</div>
                            </td>
                            <td style="padding: 1rem;">
                                <span class="tag" style="background: {{ $application->match_score >= 80 ? '#dcfce7' : '#fef08a' }}; color: {{ $application->match_score >= 80 ? '#166534' : '#854d0e' }}; border: 1px solid {{ $application->match_score >= 80 ? '#bbf7d0' : '#fde047' }}; font-weight: bold;">
                                    {{ $application->match_score }}%
                                </span>
                            </td>
                            <td style="padding: 1rem; max-width: 300px;">
                                <div style="margin-bottom: 0.5rem; font-size: 0.85rem; color: var(--dark);">
                                    <strong>CGPA:</strong> {{ $application->student->studentProfile->cgpa ?? 'N/A' }}
                                    | <strong>Uni:</strong> {{ $application->student->studentProfile->university ?? 'N/A' }}
                                </div>
                                <div>
                                    @foreach($application->student->skills as $skill)
                                        <span class="tag" style="padding: 0.2rem 0.5rem; font-size: 0.75rem;">{{ $skill->name }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                @php
                                    $statusColors = [
                                        'pending' => 'background: #f1f5f9; color: #475569;',
                                        'shortlisted' => 'background: #dbeafe; color: #1e40af;',
                                        'rejected' => 'background: #fef2f2; color: #991b1b;',
                                        'accepted' => 'background: #dcfce7; color: #166534;'
                                    ];
                                @endphp
                                <span class="tag" style="{{ $statusColors[$application->status] }} text-transform: capitalize;">
                                    {{ $application->status }}
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                <form action="{{ route('recruiter.applications.update', $application->id) }}" method="POST" style="display: flex; gap: 0.5rem;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-control" style="padding: 0.4rem; font-size: 0.85rem; width: auto; margin: 0;">
                                        <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="shortlisted" {{ $application->status == 'shortlisted' ? 'selected' : '' }}>Shortlist</option>
                                        <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Reject</option>
                                        <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accept</option>
                                    </select>
                                    <button type="submit" class="btn-primary" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

</body>
</html>
