<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Mathematics', 'slug' => 'mathematics'],
            ['name' => 'Science', 'slug' => 'science'],
            ['name' => 'History', 'slug' => 'history'],
            ['name' => 'English', 'slug' => 'english'],
            ['name' => 'General Knowledge', 'slug' => 'gk'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'],
                    'description' => "{$category['name']} quizzes and exams.",
                ]
            );
        }
    }
}
