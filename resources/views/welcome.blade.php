<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intern-ship | Skill-Based Matching</title>

    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">


</head>
<body>

    <nav class="navbar">
        <a href="/" class="logo">Intern-ship</a>
        <div class="nav-links">
            <a href="{{ route('login') }}" class="btn-login">Log In</a>
        </div>
    </nav>

    <section class="hero">
        <h1>Stop Searching. <span class="highlight">Start Matching.</span></h1>

        <p>
            The tag-based matching platform that connects students to internships based on
            <strong>actual skills</strong>, not just keywords.
        </p>

        <div class="action-container">
            <div class="role-card student">
                <h3>I'm a Student</h3>
                <p>Build your profile with verified skill tags and get matched with companies looking for exactly what you offer.</p>
                <a href="{{ route('register', ['role' => 'student']) }}" class="btn-register btn-student">Find Internships</a>
            </div>

            <div class="role-card recruiter">
                <h3>I'm a Recruiter</h3>
                <p>Post internships with mandatory skill requirements and filter candidates by Match Score instantly.</p>
                <a href="{{ route('register', ['role' => 'recruiter']) }}" class="btn-register btn-recruiter">Post Opportunity</a>
            </div>
        </div>
    </section>

    <footer>
        &copy; 2026 Intern-ship Platform. Final Year Project (0133774).
    </footer>

</body>
</html>
