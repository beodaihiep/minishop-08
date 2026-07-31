<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Lấy ID của 3 category đã tạo
        $keyboardId = Category::where('name', 'Ban phim')->value('id');
        $mouseId = Category::where('name', 'Chuot')->value('id');
        $monitorId = Category::where('name', 'Man hinh')->value('id');

        $categoryIds = [$keyboardId, $mouseId, $monitorId];

        // Phần 1: Insert 8 sản phẩm CORE
        $coreProducts = [
            ['category_id' => $keyboardId, 'sku' => 'BP-001', 'name' => 'Bàn phím cơ Logitech G Pro', 'price' => 2500000, 'qty' => 10, 'description' => 'Bàn phím cao cấp'],
            ['category_id' => $keyboardId, 'sku' => 'BP-002', 'name' => 'Bàn phím Akko 3098', 'price' => 1800000, 'qty' => 15, 'description' => 'Bàn phím cơ Akko'],
            ['category_id' => $keyboardId, 'sku' => 'BP-003', 'name' => 'Bàn phím RK68', 'price' => 900000, 'qty' => 20, 'description' => 'Bàn phím giá rẻ'],
            ['category_id' => $mouseId, 'sku' => 'CH-001', 'name' => 'Chuột Logitech G102', 'price' => 450000, 'qty' => 50, 'description' => 'Chuột quốc dân'],
            ['category_id' => $mouseId, 'sku' => 'CH-002', 'name' => 'Chuột Razer DeathAdder', 'price' => 1200000, 'qty' => 12, 'description' => 'Chuột Razer xịn'],
            ['category_id' => $monitorId, 'sku' => 'MH-001', 'name' => 'Màn hình LG 24MP60G', 'price' => 3200000, 'qty' => 8, 'description' => 'Màn hình LG 24 inch'],
            ['category_id' => $monitorId, 'sku' => 'MH-002', 'name' => 'Màn hình Dell Ultrasharp', 'price' => 5500000, 'qty' => 5, 'description' => 'Màn hình Dell cao cấp'],
            ['category_id' => $monitorId, 'sku' => 'MH-003', 'name' => 'Màn hình Asus TUF', 'price' => 4800000, 'qty' => 10, 'description' => 'Màn hình Asus 144Hz'],
        ];

        foreach ($coreProducts as $product) {
            Product::create($product);
        }

        // Phần 2: Dùng Faker tạo thêm 20 sản phẩm ngẫu nhiên
        $faker = Faker::create();
        
        for ($i = 0; $i < 20; $i++) {
            Product::create([
                'category_id' => $faker->randomElement($categoryIds),
                'sku' => $faker->unique()->numerify('SKU-#####'),
                'name' => $faker->sentence(3),
                'price' => $faker->numberBetween(100000, 9000000),
                'qty' => $faker->numberBetween(1, 15),
                'description' => $faker->paragraph(),
            ]);
        }
    }
}
