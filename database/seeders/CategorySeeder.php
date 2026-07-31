<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Ban phim', 'description' => 'Mô tả danh mục Bàn phím'],
            ['name' => 'Chuot', 'description' => 'Mô tả danh mục Chuột'],
            ['name' => 'Man hinh', 'description' => 'Mô tả danh mục Màn hình'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
