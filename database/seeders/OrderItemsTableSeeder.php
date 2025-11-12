<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderItemsTableSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::with('items')->get();
        $products = Product::take(5)->get();
        if ($orders->isEmpty() || $products->isEmpty()) {
            return;
        }

        foreach ($orders as $order) {
            // Add up to 2 items per order
            $idx = 0;
            foreach ($products->shuffle()->take(2) as $product) {
                $qty = 1 + $idx; // 1, 2
                $price = 20000 + ($idx * 5000);
                OrderItem::updateOrCreate(
                    [
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'quantity' => $qty,
                        'order_price' => $price,
                        'total_price' => $qty * $price,
                    ]
                );
                $idx++;
            }
        }
    }
}
