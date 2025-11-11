<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tạo người dùng mẫu
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // 2. GỌI CANDY SEEDER ĐỂ THÊM KẸO VÀ DANH MỤC
        // Đảm bảo bạn đã tạo file CandySeeder.php
        $this->call(CandySeeder::class);
    }
}