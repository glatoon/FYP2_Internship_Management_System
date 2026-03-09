<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Link to the student profile
    public function studentProfile()
    {
        return $this->hasOne(StudentProfile::class);
    }

    // Link to the skills pivot table
    public function skills()
    {
        return $this->belongsToMany(Skill::class);
    }

    // Link to the company profile
    public function companyProfile()
    {
        return $this->hasOne(CompanyProfile::class);
    }

    // For Recruiters: The jobs they have posted
    public function internships()
    {
        return $this->hasMany(Internship::class, 'recruiter_id');
    }

    // For Students: The jobs they have applied to
    public function applications()
    {
        return $this->hasMany(Application::class, 'student_id');
    }
}
