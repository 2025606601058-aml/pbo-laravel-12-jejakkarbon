<?php

namespace Database\Seeders;

use App\Models\EmissionFactor;
use App\Models\Reward;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin', 'email' => 'admin@jejakkarbon.test',
            'password' => 'password', 'role' => 'admin',
        ]);
        User::create([
            'name' => 'Amelia Suci', 'email' => 'amelia@jejakkarbon.test',
            'password' => 'password', 'role' => 'user',
        ]);

        $factors = [
            ['Mobil Bensin', 'transport', 'km', 0.192],
            ['Sepeda Motor', 'transport', 'km', 0.103],
            ['Bus Kota', 'transport', 'km', 0.089],
            ['Kereta Api', 'transport', 'km', 0.041],
            ['Listrik PLN', 'electricity', 'kWh', 0.87],
        ];
        foreach ($factors as [$name, $cat, $unit, $factor]) {
            EmissionFactor::create([
                'name' => $name, 'category' => $cat, 'unit' => $unit, 'factor' => $factor,
            ]);
        }

        $rewards = [
            ['Tote Bag Daur Ulang', 100, 20],
            ['Botol Minum Stainless', 250, 10],
            ['Voucher Bibit Pohon', 500, 5],
        ];
        foreach ($rewards as [$name, $cost, $stock]) {
            Reward::create(['name' => $name, 'points_cost' => $cost, 'stock' => $stock]);
        }
    }
}