<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        
        if ($categories->count() == 0) {
            echo "No categories found. Please run CategorySeeder first.\n";
            return;
        }
        
        $products = [
            [
                'name' => 'Smartphone',
                'description' => 'Latest model smartphone with advanced features',
                'category_id' => $categories->firstWhere('slug', 'electronics')->id,
                'price' => 699.99,
                'stock' => 50,
                'image' => 'images/smartphone.jpeg'
            ],
            [
                'name' => 'Laptop',
                'description' => 'High-performance laptop for work and gaming',
                'category_id' => $categories->firstWhere('slug', 'electronics')->id,
                'price' => 1299.99,
                'stock' => 30,
                'image' => 'images/Laptop.jpeg'
            ],
            [
                'name' => 'T-Shirt',
                'description' => 'Comfortable cotton t-shirt',
                'category_id' => $categories->firstWhere('slug', 'clothing')->id,
                'price' => 19.99,
                'stock' => 100,
                'image' => 'images/T-Shirt.jpeg'
            ],
            [
                'name' => 'Jeans',
                'description' => 'Denim jeans for everyday wear',
                'category_id' => $categories->firstWhere('slug', 'clothing')->id,
                'price' => 49.99,
                'stock' => 75,
                'image' => 'images/Jeans.jpeg'
            ],
            [
                'name' => 'Garden Tools Set',
                'description' => 'Complete set of gardening tools',
                'category_id' => $categories->firstWhere('slug', 'home-garden')->id,
                'price' => 89.99,
                'stock' => 25,
                'image' => 'images/Garden Tools Set.jpeg'
            ],
            [
                'name' => 'Laravel Guide',
                'description' => 'Comprehensive guide to Laravel development',
                'category_id' => $categories->firstWhere('slug', 'books')->id,
                'price' => 29.99,
                'stock' => 200,
                'image' => 'images/Laravel Guide .jpeg'
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}