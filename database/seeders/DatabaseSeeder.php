<?php

namespace Database\Seeders;

use App\Models\Motor;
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
        User::factory()->create([
            'name' => 'Admin Rental',
            'email' => 'admin@rental.test',
            'role' => 'admin',
        ]);

        Motor::insert([
            [
                'code' => 'MTR-001',
                'brand' => 'Honda',
                'model_name' => 'Vario 160',
                'plate_number' => 'B 1234 UJK',
                'color' => 'Hitam',
                'year' => 2024,
                'transmission' => 'matic',
                'engine_cc' => 160,
                'daily_rate' => 150000,
                'status' => 'available',
                'description' => 'Unit irit dan nyaman untuk dalam kota.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'MTR-002',
                'brand' => 'Yamaha',
                'model_name' => 'NMAX',
                'plate_number' => 'B 5678 UJK',
                'color' => 'Silver',
                'year' => 2023,
                'transmission' => 'matic',
                'engine_cc' => 155,
                'daily_rate' => 190000,
                'status' => 'available',
                'description' => 'Cocok untuk perjalanan menengah-jauh.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'MTR-003',
                'brand' => 'Honda',
                'model_name' => 'CB150R',
                'plate_number' => 'B 9012 UJK',
                'color' => 'Merah',
                'year' => 2022,
                'transmission' => 'manual',
                'engine_cc' => 150,
                'daily_rate' => 170000,
                'status' => 'available',
                'description' => 'Unit sport untuk penyewa yang suka performa.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
