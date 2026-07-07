<?php

namespace Database\Seeders;

use App\Models\Medicine;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@medtrip.test'],
            [
                'name' => 'Medtrip Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'customer@medtrip.test'],
            [
                'name' => 'Test Customer',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );

        $medicines = [
            ['name' => 'Paracetamol 500mg', 'description' => 'Pain reliever and fever reducer.', 'price' => 25.00, 'stock' => 150],
            ['name' => 'Amoxicillin 250mg', 'description' => 'Antibiotic for bacterial infections.', 'price' => 85.50, 'stock' => 60],
            ['name' => 'Cetirizine 10mg', 'description' => 'Antihistamine for allergy relief.', 'price' => 18.00, 'stock' => 200],
            ['name' => 'Vitamin C 1000mg', 'description' => 'Immune system support supplement.', 'price' => 45.00, 'stock' => 120],
            ['name' => 'Ibuprofen 400mg', 'description' => 'Anti-inflammatory pain reliever.', 'price' => 30.00, 'stock' => 90],
            ['name' => 'ORS Sachets', 'description' => 'Oral rehydration salts.', 'price' => 12.00, 'stock' => 300],
        ];

        foreach ($medicines as $medicine) {
            Medicine::firstOrCreate(['name' => $medicine['name']], $medicine);
        }
    }
}
