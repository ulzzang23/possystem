<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitsTableSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            'pcs',
            'box',
            'kg',
            'gram',
            'liter',
        ];

        foreach ($units as $name) {
            Unit::updateOrCreate(['name' => $name], ['name' => $name]);
        }
    }
}
