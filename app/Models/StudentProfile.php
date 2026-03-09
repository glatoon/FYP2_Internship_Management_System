<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentProfile extends Model
{
    protected $fillable = [
        'user_id', 'university', 'cgpa', 'graduation_date', 'bio', 'other_skills', 'resume_path', 'portfolio_url'
    ];
}
