<?php

namespace Database\Seeders;

use App\Models\Adjustment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdjustmentsTableSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 2; $i++) {
            $number = 'ADJ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            Adjustment::updateOrCreate(
                ['adjustment_number' => $number],
                [
                    'adjustment_date' => now()->subDays(2 - $i)->toDateString(),
                    'description' => 'Sample stock adjustment ' . $i,
                    'total' => 0,
                    'image' => null,
                ]
            );
        }
    }
}
