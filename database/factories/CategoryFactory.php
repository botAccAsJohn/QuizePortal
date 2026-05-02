<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Use predefined categories to ensure consistency across seeders
        $categories = [
            [
                'name' => 'Mathematics',
                'description' => 'Covers arithmetic, algebra, geometry, and calculus.',
            ],
            [
                'name' => 'Science',
                'description' => 'Includes physics, chemistry, and biology subjects.',
            ],
            [
                'name' => 'History',
                'description' => 'World history, ancient civilizations, and modern events.',
            ],
            [
                'name' => 'English',
                'description' => 'Grammar, literature, comprehension, and writing skills.',
            ],
            [
                'name' => 'General Knowledge',
                'description' => 'General knowledge across multiple domains.',
            ],
        ];

        // Cycle through predefined categories
        static $categoryIndex = 0;
        $category = $categories[$categoryIndex % count($categories)];
        $categoryIndex++;

        return [
            'name' => $category['name'],
            'slug' => Str::slug($category['name']),
            'description' => $category['description'],
        ];
    }
}
