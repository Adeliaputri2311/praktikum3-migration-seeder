<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Book Categories
        DB::table('categories')->insert([
            ['id' => 1, 'category' => 'Fiction'],
            ['id' => 2, 'category' => 'Non-Fiction'],
            ['id' => 3, 'category' => 'Science'],
            ['id' => 4, 'category' => 'Technology'],
            ['id' => 5, 'category' => 'Biography'],
            ['id' => 6, 'category' => 'Adventure'],
            ['id' => 7, 'category' => 'Mystery'],
            ['id' => 8, 'category' => 'Romance'],
        ]);
    }
}
