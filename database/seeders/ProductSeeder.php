<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

/**
 * ProductSeeder
 * 
 * Seeds the database with sample laundry service products
 */
class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $washFold = Category::where('slug', 'wash-fold')->first();
        $dryCleaning = Category::where('slug', 'dry-cleaning')->first();
        $ironing = Category::where('slug', 'ironing')->first();
        $express = Category::where('slug', 'express-service')->first();

        $products = [];

        // Wash & Fold Products
        if ($washFold) {
            $products[] = [
                'category_id' => $washFold->id,
                'name' => 'Standard Wash & Fold (per lb)',
                'description' => 'Professional washing and folding service. Clean, fresh, and neatly folded clothes.',
                'price' => 2.50,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'standard-wash-fold-per-lb',
                'image' => 'wash-fold-1.jpg',
            ];

            $products[] = [
                'category_id' => $washFold->id,
                'name' => 'Bulk Wash & Fold (20+ lbs)',
                'description' => 'Special pricing for bulk orders. Minimum 20 lbs required.',
                'price' => 2.00,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'bulk-wash-fold',
                'image' => 'bulk-wash-fold.jpg',
            ];
        }

        // Dry Cleaning Products
        if ($dryCleaning) {
            $products[] = [
                'category_id' => $dryCleaning->id,
                'name' => 'Suit Dry Cleaning',
                'description' => 'Expert dry cleaning for suits and formal wear. Perfect for business attire.',
                'price' => 15.00,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'suit-dry-cleaning',
                'image' => 'suit-dry-cleaning.jpg',
            ];

            $products[] = [
                'category_id' => $dryCleaning->id,
                'name' => 'Dress Dry Cleaning',
                'description' => 'Delicate dry cleaning for dresses and formal gowns.',
                'price' => 12.00,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'dress-dry-cleaning',
                'image' => 'dress-dry-cleaning.jpg',
            ];

            $products[] = [
                'category_id' => $dryCleaning->id,
                'name' => 'Coat Dry Cleaning',
                'description' => 'Professional dry cleaning for winter coats and jackets.',
                'price' => 18.00,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'coat-dry-cleaning',
                'image' => 'coat-dry-cleaning.jpg',
            ];
        }

        // Ironing Products
        if ($ironing) {
            $products[] = [
                'category_id' => $ironing->id,
                'name' => 'Shirt Pressing',
                'description' => 'Professional pressing and ironing for dress shirts.',
                'price' => 3.50,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'shirt-pressing',
                'image' => 'shirt-pressing.jpg',
            ];

            $products[] = [
                'category_id' => $ironing->id,
                'name' => 'Pants Pressing',
                'description' => 'Crisp pressing service for trousers and pants.',
                'price' => 4.00,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'pants-pressing',
                'image' => 'pants-pressing.jpg',
            ];
        }

        // Express Service Products
        if ($express) {
            $products[] = [
                'category_id' => $express->id,
                'name' => 'Same Day Service',
                'description' => 'Get your laundry done the same day. Drop off by 10 AM, ready by 6 PM.',
                'price' => 35.00,
                'stock' => 999,
                'is_active' => true,
                'slug' => 'same-day-service',
                'image' => 'same-day-service.jpg',
            ];

            $products[] = [
                'category_id' => $express->id,
                'name' => '2-Hour Express',
                'description' => 'Ultra-fast service. Your laundry ready in just 2 hours.',
                'price' => 50.00,
                'stock' => 999,
                'is_active' => true,
                'slug' => '2-hour-express',
                'image' => '2-hour-express.jpg',
            ];
        }

        // Create all products
        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
