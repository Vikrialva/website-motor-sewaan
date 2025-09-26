<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat akun admin
        User::create([
            'name' => 'Wahyu Admin',
            'email' => 'wahyu@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password123'), // Password default: password123
            'role' => 'admin',
        ]);
    }
}