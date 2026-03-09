<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = ['name', 'category'];

    // The jobs that require this skill
    public function internships()
    {
        return $this->belongsToMany(Internship::class)->withPivot('is_mandatory')->withTimestamps();
    }
}
