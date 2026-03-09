<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    protected $fillable = [
        'recruiter_id', 'title', 'description', 'location', 'duration', 'allowance', 'status'
    ];

    // The recruiter who owns this posting
    public function recruiter()
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    // The tags required for this job
    public function skills()
    {
        return $this->belongsToMany(Skill::class)->withPivot('is_mandatory')->withTimestamps();
    }

    // The applications submitted for this job
    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}
