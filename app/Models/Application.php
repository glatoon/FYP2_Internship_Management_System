<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'student_id', 'internship_id', 'match_score', 'status'
    ];

    // The student who applied
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    // The job they applied for
    public function internship()
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }
}
