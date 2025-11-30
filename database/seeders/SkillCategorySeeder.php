<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SkillCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Web Development',
            'Mobile Development',
            'Database',
            'DevOps',
            'Cloud Computing',
            'Machine Learning',
            'Data Science',
            'Cybersecurity',
            'UI/UX Design',
            'Project Management',
            'Quality Assurance',
            'Business Analysis',
            'Communication',
            'Leadership',
            'Problem Solving',
        ];

        foreach ($categories as $category) {
            DB::table('skill_categories')->insert([
                'name' => $category,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

    }
}
