<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\AuthController; // <--- THIS IS CRITICAL
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;

// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// Registration Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Login Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Student Profile Setup
Route::get('/student/profile', [StudentProfileController::class, 'create'])->name('student.profile.create');
Route::post('/student/profile', [StudentProfileController::class, 'store'])->name('student.profile.store');

// Student Profile Edit
Route::get('/student/profile/edit', [StudentProfileController::class, 'edit'])->name('student.profile.edit');
Route::put('/student/profile/update', [StudentProfileController::class, 'update'])->name('student.profile.update');



// Dashboards
Route::middleware(['auth'])->group(function () {
    // Student Dashboard
    Route::get('/student/dashboard', [StudentController::class, 'dashboard'])->name('student.dashboard');

    Route::get('/recruiter/dashboard', function () {
        return "<h1>Welcome to the Recruiter Dashboard</h1>";
    })->name('recruiter.dashboard');

    // Student - View & Apply to Jobs
    Route::get('/internships/{internship}', [InternshipController::class, 'show'])->name('student.internships.show');
    Route::post('/internships/{internship}/apply', [ApplicationController::class, 'store'])->name('student.applications.store');

    // Recruiter Profile Setup
    Route::get('/recruiter/profile', [CompanyProfileController::class, 'create'])->name('recruiter.profile.create');
    Route::post('/recruiter/profile', [CompanyProfileController::class, 'store'])->name('recruiter.profile.store');

    // Recruiter Dashboard
    Route::get('/recruiter/dashboard', [RecruiterController::class, 'dashboard'])->name('recruiter.dashboard');

    // Recruiter - Manage Internships
    Route::get('/recruiter/internships/create', [InternshipController::class, 'create'])->name('recruiter.internships.create');
    Route::post('/recruiter/internships', [InternshipController::class, 'store'])->name('recruiter.internships.store');

    // Recruiter - ATS Pipeline
    Route::get('/recruiter/internships/{internship}/applicants', [InternshipController::class, 'applicants'])->name('recruiter.internships.applicants');
    Route::patch('/recruiter/applications/{application}/status', [ApplicationController::class, 'updateStatus'])->name('recruiter.applications.update');

    // Recruiter - Job Lifecycle
    Route::patch('/recruiter/internships/{internship}/toggle-status', [InternshipController::class, 'toggleStatus'])->name('recruiter.internships.toggle');

    // Recruiter - Job Lifecycle
    Route::patch('/recruiter/internships/{internship}/toggle-status', [InternshipController::class, 'toggleStatus'])->name('recruiter.internships.toggle');
});

// Admin Control Panel (Protected by 'auth' and 'admin' middleware)
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::patch('/company/{company}/verify', [AdminController::class, 'verifyCompany'])->name('company.verify');

    // The new kill switch route
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('user.destroy');
});
