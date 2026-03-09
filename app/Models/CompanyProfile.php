<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'user_id', 'company_name', 'registration_number', 'industry', 'address', 'website', 'logo_path'
    ];
}
