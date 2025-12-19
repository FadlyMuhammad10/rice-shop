<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ProductCategory;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['category_name' => 'Premium', 'category_slug' => 'premium', 'category_code' => 'PRM'],
        ];

        foreach ($categories as $category) {
            ProductCategory::updateOrCreate(['category_name' => $category['category_name']], $category);
        }
    }
}
