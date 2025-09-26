<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Motor;
use App\Models\RentalRate;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin System',
            'email' => 'admin@persewaan-motor.com',
            'phone' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // Create Pemilik User
        $pemilik = User::create([
            'name' => 'Budi Pemilik',
            'email' => 'pemilik@persewaan-motor.com',
            'phone' => '081234567891',
            'role' => 'pemilik',
            'password' => Hash::make('password123'),
        ]);

        // Create Penyewa User
        $penyewa = User::create([
            'name' => 'Sari Penyewa',
            'email' => 'penyewa@persewaan-motor.com',
            'phone' => '081234567892',
            'role' => 'penyewa',
            'password' => Hash::make('password123'),
        ]);

        // Create Sample Motors
        $motor1 = Motor::create([
            'owner_id' => $pemilik->id,
            'brand' => 'Honda Beat',
            'type_cc' => '125',
            'plate_number' => 'B 1234 XYZ',
            'status' => 'verified',
            'base_price' => 50000,
        ]);

        $motor2 = Motor::create([
            'owner_id' => $pemilik->id,
            'brand' => 'Yamaha Mio',
            'type_cc' => '125',
            'plate_number' => 'B 5678 ABC',
            'status' => 'available',
            'base_price' => 45000,
        ]);

        $motor3 = Motor::create([
            'owner_id' => $pemilik->id,
            'brand' => 'Suzuki Nex',
            'type_cc' => '100',
            'plate_number' => 'B 9876 DEF',
            'status' => 'pending',
            'base_price' => 40000,
        ]);

        // Create Rental Rates
        RentalRate::create([
            'motor_id' => $motor1->id,
            'daily_rate' => 50000,
            'weekly_rate' => 300000,
            'monthly_rate' => 1200000,
        ]);

        RentalRate::create([
            'motor_id' => $motor2->id,
            'daily_rate' => 45000,
            'weekly_rate' => 270000,
            'monthly_rate' => 1080000,
        ]);

        $this->command->info('Test data created successfully!');
        $this->command->info('Admin: admin@persewaan-motor.com / password123');
        $this->command->info('Pemilik: pemilik@persewaan-motor.com / password123');
        $this->command->info('Penyewa: penyewa@persewaan-motor.com / password123');
    }
}
