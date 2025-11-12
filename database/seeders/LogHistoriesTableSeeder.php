<?php

namespace Database\Seeders;

use App\Models\LogHistory;
use Illuminate\Database\Seeder;

class LogHistoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        LogHistory::updateOrCreate(
            ['table_name' => 'users', 'entity_id' => 1, 'action' => 'created'],
            [
                'user' => 'system',
                'old_data' => null,
                'new_data' => ['id' => 1, 'name' => 'Administrator'],
                'timestamp' => now(),
            ]
        );
    }
}
