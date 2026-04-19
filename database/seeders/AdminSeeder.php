<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@intern-ship.com'], // Ensures we don't duplicate it
            [
                'name' => 'System Admin',
                'password' => Hash::make('admin123'), // Change this in production
                'role' => 'admin', // Assuming your users table uses a 'role' string
            ]
        );
    }
}
