<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class OrdersTableSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::take(3)->get();
        $now = now();

        foreach ($customers as $idx => $customer) {
            $subtotal = 100000 + ($idx * 25000); // example subtotal
            $percent = $idx === 0 ? 0 : 5; // some discount
            $amount = round($subtotal * ($percent / 100), 2);
            $total = $subtotal - $amount;
            $paid = $total; // fully paid
            $change = 0;

            Order::updateOrCreate(
                ['order_number' => 'ORD-' . $now->format('Ymd') . '-' . strtoupper(Str::random(6))],
                [
                    'order_date' => $now->copy()->subDays(2 - $idx),
                    'customer_id' => $customer->id,
                    'cash_id' => null,
                    'total_cost_before' => $subtotal,
                    'percent_discount' => $percent,
                    'amount_discount' => $amount,
                    'input_payment' => $paid,
                    'return_payment' => $change,
                    'total_cost' => $total,
                    'status' => 'completed',
                    'image' => null,
                    'description' => 'Sample order ' . ($idx + 1),
                    'type_payment' => 'cash',
                ]
            );
        }
    }
}
