<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'nama_admin' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'no_hp' => '081234567890',
            ]
        );
    }
}