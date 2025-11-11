<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class CandySeeder extends Seeder
{
    public function run(): void
    {
        // Tạo Category mẫu (nếu chưa có)
        $chocolate = Category::firstOrCreate(['name' => 'Sô cô la']);
        $gummy = Category::firstOrCreate(['name' => 'Kẹo Dẻo']);

        Product::create([
            'name' => 'Kẹo Sô cô la Hạnh nhân',
            'category_id' => $chocolate->id,
            'description' => 'Sô cô la sữa bọc hạnh nhân giòn.',
            'flavor' => 'Sô cô la',
            'price' => 12.50,
            'stock_quantity' => 150,
            'image_url' => 'images/keoa2.png',
        ]);

        Product::create([
            'name' => 'Kẹo Dẻo Hình Gấu',
            'category_id' => $gummy->id,
            'description' => 'Kẹo dẻo tổng hợp 5 loại trái cây.',
            'flavor' => 'Trái cây',
            'price' => 5.99,
            'stock_quantity' => 300,
            'image_url' => 'images/keoa1.png',
        ]);
        
    }
} 