<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Unit;
use App\Models\ProductUnit;
use Illuminate\Database\Seeder;

class ProductUnitsTableSeeder extends Seeder
{
    public function run(): void
    {
        $baseUnit = Unit::where('name', 'pcs')->first() ?? Unit::first();
        if (!$baseUnit) {
            return; // units seeder should have created some; if not, skip
        }

        $products = Product::all();
        foreach ($products as $product) {
            // Ensure base unit row exists per product
            ProductUnit::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'unit_id' => $baseUnit->id,
                ],
                [
                    'conversion_factor' => 1,
                    'purchase_price' => 0,
                    'cost_price' => 0,
                    'price_before_discount' => 0,
                    'is_base' => true,
                    'note' => 'Base unit',
                ]
            );
        }
    }
}
