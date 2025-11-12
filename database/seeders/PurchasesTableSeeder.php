<?php

namespace Database\Seeders;

use App\Models\Cash;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class PurchasesTableSeeder extends Seeder
{
    public function run(): void
    {
        $supplier = Supplier::first();
        $cash = Cash::where('name', 'Main Cash')->first() ?? Cash::first();
        if (!$supplier) {
            return;
        }

        for ($i = 1; $i <= 2; $i++) {
            $number = 'PUR-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
            $total = 150000 * $i;

            Purchase::updateOrCreate(
                ['purchase_number' => $number],
                [
                    'purchase_date' => now()->subDays(3 - $i),
                    'supplier_id' => $supplier->id,
                    'cash_id' => $cash?->id,
                    'total_cost' => $total,
                    'status' => 'completed',
                    'image' => null,
                    'description' => 'Sample purchase ' . $i,
                    'type_payment' => 'cash',
                ]
            );
        }
    }
}
