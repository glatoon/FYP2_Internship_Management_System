<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillsSeeder extends Seeder
{
    public function run()
    {
        $skills = [
            // Hard Skills - Languages
            ['name' => 'PHP', 'category' => 'Language'],
            ['name' => 'Python', 'category' => 'Language'],
            ['name' => 'Java', 'category' => 'Language'],
            ['name' => 'JavaScript', 'category' => 'Language'],
            ['name' => 'SQL', 'category' => 'Language'],
            ['name' => 'C++', 'category' => 'Language'],

            // Hard Skills - Frameworks/Tools
            ['name' => 'Laravel', 'category' => 'Framework'],
            ['name' => 'React', 'category' => 'Framework'],
            ['name' => 'Vue.js', 'category' => 'Framework'],
            ['name' => 'Node.js', 'category' => 'Framework'],
            ['name' => 'Git', 'category' => 'Tool'],
            ['name' => 'Docker', 'category' => 'Tool'],

            // Soft Skills (Crucial for Match Score)
            ['name' => 'Communication', 'category' => 'Soft Skill'],
            ['name' => 'Teamwork', 'category' => 'Soft Skill'],
            ['name' => 'Problem Solving', 'category' => 'Soft Skill'],
            ['name' => 'Leadership', 'category' => 'Soft Skill'],
            ['name' => 'Adaptability', 'category' => 'Soft Skill'],
            ['name' => 'Time Management', 'category' => 'Soft Skill'],
        ];

        DB::table('skills')->insert($skills);
    }
}
