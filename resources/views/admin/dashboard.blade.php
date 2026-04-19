<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Admin | Intern-ship</title>
    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
    <style>
        .admin-nav { background: #0f172a; } /* Darker nav to signify God Mode */
    </style>
</head>
<body>

<nav class="navbar admin-nav">
    <a href="#" class="logo" style="color: white;">Intern-ship [ADMIN]</a>
    <div class="nav-links">
        <span style="color: #94a3b8;">System Administrator</span>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout" style="border-color: #334155; color: white;">Logout</button>
        </form>
    </div>
</nav>

<div class="dashboard-container">

    <div style="display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #e2e8f0; padding-bottom: 1rem; margin-bottom: 2rem;">
        <div>
            <h2 style="margin: 0; font-size: 1.8rem;">System Control Panel</h2>
            <p style="color: var(--secondary); margin: 0.5rem 0 0 0;">Manage platform integrity and user access.</p>
        </div>
    </div>

    @if (session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; border: 1px solid #bbf7d0;">
            ✓ {{ session('success') }}
        </div>
    @endif

    <div class="stats-grid" style="margin-bottom: 3rem;">
        <div class="stat-box" style="background: #f8fafc; border: 1px solid #e2e8f0;">
            <div class="stat-number">{{ $stats['total_students'] }}</div>
            <div class="stat-label">Registered Students</div>
        </div>
        <div class="stat-box" style="background: #f8fafc; border: 1px solid #e2e8f0;">
            <div class="stat-number">{{ $stats['total_recruiters'] }}</div>
            <div class="stat-label">Registered Recruiters</div>
        </div>
        <div class="stat-box" style="background: #f8fafc; border: 1px solid #e2e8f0;">
            <div class="stat-number">{{ $stats['active_internships'] }}</div>
            <div class="stat-label">Active Job Postings</div>
        </div>
    </div>

    <h3 style="margin-bottom: 1rem;">Pending Company Verifications</h3>

    @if($pendingCompanies->isEmpty())
        <div class="card" style="text-align: center; padding: 3rem 1rem; background: #f8fafc; box-shadow: none; border: 1px dashed #cbd5e1;">
            <h4 style="color: var(--secondary); margin: 0;">All clear. No pending companies to verify.</h4>
        </div>
    @else
        <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Company Name</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">SSM Number</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Industry & Location</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pendingCompanies as $company)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 1rem;">
                                <strong>{{ $company->company_name }}</strong>
                                <div style="font-size: 0.85rem; color: var(--secondary); margin-top: 0.25rem;">Rep: {{ $company->user->name }} ({{ $company->user->email }})</div>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="font-family: monospace; background: #f1f5f9; padding: 0.2rem 0.5rem; border-radius: 4px;">{{ $company->ssm_number }}</span>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="margin-bottom: 0.25rem; font-size: 0.9rem;">{{ $company->industry }}</div>
                                <div style="font-size: 0.85rem; color: var(--secondary);">{{ $company->address }}</div>
                            </td>
                            <td style="padding: 1rem;">
                                <form action="{{ route('admin.company.verify', $company->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-primary" style="background: #16a34a; border-color: #15803d; padding: 0.4rem 0.8rem; font-size: 0.85rem;">Approve & Verify</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
<h3 style="margin-top: 3rem; margin-bottom: 1rem;">Platform User Directory</h3>

    @if($allUsers->isEmpty())
        <div class="card" style="text-align: center; padding: 3rem 1rem; background: #f8fafc; box-shadow: none; border: 1px dashed #cbd5e1;">
            <p style="color: var(--secondary); margin: 0;">No users registered yet.</p>
        </div>
    @else
        <div style="background: white; border-radius: 8px; border: 1px solid #e2e8f0; overflow: hidden; margin-bottom: 3rem;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="background: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">User Name & Email</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Role</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase;">Joined Date</th>
                        <th style="padding: 1rem; font-size: 0.85rem; color: var(--secondary); text-transform: uppercase; text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allUsers as $platformUser)
                        <tr style="border-bottom: 1px solid #e2e8f0;">
                            <td style="padding: 1rem;">
                                <strong>{{ $platformUser->name }}</strong>
                                <div style="font-size: 0.85rem; color: var(--secondary); margin-top: 0.25rem;">{{ $platformUser->email }}</div>
                            </td>
                            <td style="padding: 1rem;">
                                <span class="tag" style="background: {{ $platformUser->role === 'student' ? '#eff6ff' : '#f5f3ff' }}; color: {{ $platformUser->role === 'student' ? '#1d4ed8' : '#6d28d9' }}; border: 1px solid {{ $platformUser->role === 'student' ? '#bfdbfe' : '#ddd6fe' }}; text-transform: capitalize;">
                                    {{ $platformUser->role }}
                                </span>
                            </td>
                            <td style="padding: 1rem; font-size: 0.9rem; color: var(--secondary);">
                                {{ $platformUser->created_at->format('M d, Y') }}
                            </td>
                            <td style="padding: 1rem; text-align: right;">
                                <form action="{{ route('admin.user.destroy', $platformUser->id) }}" method="POST" onsubmit="return confirm('WARNING: Are you sure you want to permanently delete this user and all their data?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-primary" style="background: #dc2626; border-color: #b91c1c; padding: 0.4rem 0.8rem; font-size: 0.85rem;">Delete User</button>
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
