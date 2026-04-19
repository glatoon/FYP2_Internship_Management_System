<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'ssm_number',
        'industry',
        'address',
        'website',
        'description',
        'is_verified' // <-- Make sure this is in here so the Admin can update it!
    ];

    // The missing link:
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
