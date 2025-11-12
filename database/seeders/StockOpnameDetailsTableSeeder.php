<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use Illuminate\Database\Seeder;

class StockOpnameDetailsTableSeeder extends Seeder
{
    public function run(): void
    {
        $opnames = StockOpname::all();
        $products = Product::take(5)->get();
        if ($opnames->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($opnames as $opn) {
            $i = 0;
            foreach ($products->shuffle()->take(2) as $product) {
                $system = 10 + $i * 5; // example system stock
                $physical = $system + ($i === 0 ? -2 : 3); // simulate diff
                StockOpnameDetail::updateOrCreate(
                    [
                        'stock_opname_id' => $opn->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'system_stock' => $system,
                        'physical_stock' => $physical,
                        'difference' => $physical - $system,
                        'description_detail' => 'Auto generated sample',
                    ]
                );
                $i++;
            }
        }
    }
}
