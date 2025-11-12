<?php

namespace Database\Seeders;

use App\Models\Cash;
use App\Models\Order;
use App\Models\ProfitLoss;
use App\Models\Purchase;
use App\Models\Transaction;
use Illuminate\Database\Seeder;

class ProfitLossesTableSeeder extends Seeder
{
    public function run(): void
    {
        $cash = Cash::where('name', 'Main Cash')->first() ?? Cash::first();
        $order = Order::first();
        $purchase = Purchase::first();
        $transaction = Transaction::first();

        if ($order) {
            ProfitLoss::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'cash_id' => $cash?->id,
                    'date' => $order->order_date,
                    'category' => 'income',
                    'amount' => $order->total_cost,
                ]
            );
        }

        if ($purchase) {
            ProfitLoss::updateOrCreate(
                ['purchase_id' => $purchase->id],
                [
                    'cash_id' => $cash?->id,
                    'date' => $purchase->purchase_date,
                    'category' => 'expense',
                    'amount' => -$purchase->total_cost,
                ]
            );
        }

        if ($transaction) {
            ProfitLoss::updateOrCreate(
                ['transaction_id' => $transaction->id],
                [
                    'cash_id' => $cash?->id,
                    'date' => $transaction->date,
                    'category' => $transaction->category?->parent_type ?? 'other',
                    'amount' => $transaction->amount,
                ]
            );
        }
    }
}
