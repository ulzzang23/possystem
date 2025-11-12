<?php

namespace Database\Seeders;

use App\Models\Adjustment;
use App\Models\AdjustmentDetail;
use App\Models\Product;
use Illuminate\Database\Seeder;

class AdjustmentDetailsTableSeeder extends Seeder
{
    public function run(): void
    {
        $adjustments = Adjustment::all();
        $products = Product::take(5)->get();
        if ($adjustments->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($adjustments as $adj) {
            $i = 0;
            foreach ($products->shuffle()->take(2) as $product) {
                $qty = $i === 0 ? 2 : -1; // example: add 2, remove 1
                AdjustmentDetail::updateOrCreate(
                    [
                        'adjustment_id' => $adj->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'name' => $product->name,
                        'product_code' => $product->product_code,
                        'quantity' => $qty,
                        'reason' => $qty > 0 ? 'Stock count increase' : 'Damaged item',
                    ]
                );
                $i++;
            }
        }
    }
}
