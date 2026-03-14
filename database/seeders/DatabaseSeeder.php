<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Sử dụng updateOrCreate để tránh lỗi trùng lặp email
        
        // 1. Admin mặc định
        User::updateOrCreate(
            ['email' => 'admin1@gmail.com'], // Điều kiện kiểm tra
            [
                'name' => 'Admin',
                'phone' => '0000000000',
                'password' => Hash::make('123456'),
                'role' => 'admin'
            ]
        );

        // 2. Người dân mẫu
        User::updateOrCreate(
            ['email' => 'citizen1@gmail.com'],
            [
                'name' => 'Nguyen Van A',
                'phone' => '0912345678',
                'password' => Hash::make('123456'),
                'role' => 'citizen'
            ]
        );

        // 3. Cứu hộ mẫu
        User::updateOrCreate(
            ['email' => 'rescuer1@gmail.com'],
            [
                'name' => 'Doi Cuu Ho 1',
                'phone' => '0988888888',
                'password' => Hash::make('123456'),
                'role' => 'rescuer'
            ]
        );
    }
}