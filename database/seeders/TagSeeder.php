<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            ['name' => 'PHP', 'slug' => 'php'],
            ['name' => 'Laravel', 'slug' => 'laravel'],
            ['name' => 'MySQL', 'slug' => 'mysql'],
            ['name' => 'Bootstrap', 'slug' => 'bootstrap'],
            ['name' => 'JavaScript', 'slug' => 'javascript'],
            ['name' => 'Artificial Intelligence', 'slug' => 'ai'],
            ['name' => 'Machine Learning', 'slug' => 'machine-learning'],
            ['name' => 'Data Science', 'slug' => 'data-science'],
            ['name' => 'Cybersecurity', 'slug' => 'cybersecurity'],
            ['name' => 'Cloud', 'slug' => 'cloud'],
            ['name' => 'Database', 'slug' => 'database'],
            ['name' => 'Programming', 'slug' => 'programming'],
        ];

        foreach ($tags as $tag) {
            DB::table('tags')->updateOrInsert(
                ['slug' => $tag['slug']],
                [
                    'name' => $tag['name'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}