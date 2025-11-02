<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = DB::table('categories')->pluck('id')->toArray();

        $products = [
            [
                'id' => Str::uuid(),
                'name' => 'iPhone 15',
                'description' => 'Latest Apple smartphone',
                'price' => 1200.00,
                'image' => 'products/iphone15.jpg',
                'category_id' => $categories[0],
            ],
            [
                'id' => Str::uuid(),
                'name' => 'T-shirt',
                'description' => 'Comfortable cotton t-shirt',
                'price' => 25.00,
                'image' => 'products/tshirt.jpg',
                'category_id' => $categories[1],
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Laravel Book',
                'description' => 'Learn Laravel step by step',
                'price' => 40.00,
                'image' => 'products/laravel_book.jpg',
                'category_id' => $categories[2],
            ],
        ];

        DB::table('products')->insert($products);
    }
}
