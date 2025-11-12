<?php

namespace Database\Seeders;

use App\Models\StockOpname;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StockOpnamesTableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 2; $i++) {
            $number = 'OPN-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            StockOpname::updateOrCreate(
                ['opname_number' => $number],
                [
                    'opname_date' => now()->subDays(1 + (2 - $i))->toDateString(),
                    'description' => 'Sample stock opname ' . $i,
                    'image' => null,
                ]
            );
        }
    }
}
