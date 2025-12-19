<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * CategorySeeder
 * 
 * Seeds the database with sample laundry service categories
 */
class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Wash & Fold',
                'description' => 'Professional washing and folding services for your everyday laundry needs.',
                'slug' => 'wash-fold',
            ],
            [
                'name' => 'Dry Cleaning',
                'description' => 'Expert dry cleaning services for delicate and formal garments.',
                'slug' => 'dry-cleaning',
            ],
            [
                'name' => 'Ironing',
                'description' => 'Professional pressing and ironing services for crisp, wrinkle-free clothes.',
                'slug' => 'ironing',
            ],
            [
                'name' => 'Express Service',
                'description' => 'Fast turnaround service for urgent laundry needs.',
                'slug' => 'express-service',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
