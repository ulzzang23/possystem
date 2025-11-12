<?php

namespace Database\Seeders;

use App\Models\Cash;
use Illuminate\Database\Seeder;

class CashesTableSeeder extends Seeder
{
    public function run(): void
    {
        Cash::updateOrCreate(
            ['name' => 'Main Cash'],
            ['amount' => 0]
        );
    }
}
