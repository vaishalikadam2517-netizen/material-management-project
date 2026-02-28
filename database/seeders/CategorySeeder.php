<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Seed default categories as per requirement
        $categories = [
            'Raw material',
            'Finish goods',
            'Spares',
            'Machines',
            'others'
        ];

        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }
    }
}