<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;

class SkillSeeder extends Seeder
{
    public function run()
    {
        $skills = [
            'Laravel Framework',
            'UI/UX Design (Figma)',
            'Frontend (Tailwind/Bootstrap)',
            'Database MySQL',
            'Python Data Science',
            'Video Editing',
            'Public Speaking',
            'Copywriting',
            'Project Management'
        ];

        foreach ($skills as $skill) {
            Skill::create(['name' => $skill]);
        }
    }
}