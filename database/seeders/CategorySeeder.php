<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $categories = [
            [
                'id' => Str::uuid(),
                'name' => 'Electronics',
                'description' => 'Electronic gadgets and devices',
                'image' => 'categories/electronics.jpg',
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Clothing',
                'description' => 'Men and Women clothing',
                'image' => 'categories/clothing.jpg',
            ],
            [
                'id' => Str::uuid(),
                'name' => 'Books',
                'description' => 'All kinds of books',
                'image' => 'categories/books.jpg',
            ],
        ];

        DB::table('categories')->insert($categories);
    }
}
