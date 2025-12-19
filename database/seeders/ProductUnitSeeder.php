<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\ProductUnit;

class ProductUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Kilogram', 'symbol' => 'kg'],
            ['name' => 'Karung', 'symbol' => 'karung'],
        ];

        foreach ($units as $unit) {
            ProductUnit::updateOrCreate(['name' => $unit['name']], $unit);
        }
    }
}
