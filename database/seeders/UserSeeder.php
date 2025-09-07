<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin Ahmad-SHD',
            'username' => 'naraaaluvv',
            'email' => 'admin@ahmadshd.com',
            'password' => Hash::make('191208'),
            'user_type' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jakarta, Indonesia',
        ]);

        // User
        User::create([
            'name' => 'User Ahmad-SHD',
            'username' => 'cobacik',
            'email' => 'user@ahmadshd.com',
            'password' => Hash::make('12345'),
            'user_type' => 'user',
            'phone' => '081234567891',
            'address' => 'Bandung, Indonesia',
        ]);
    }
}
