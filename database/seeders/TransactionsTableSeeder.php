<?php

namespace Database\Seeders;

use App\Models\Cash;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Database\Seeder;

class TransactionsTableSeeder extends Seeder
{
    public function run(): void
    {
        $cash = Cash::where('name', 'Main Cash')->first() ?? Cash::first();
        $incomeCat = TransactionCategory::where('parent_type', 'income')->first();
        $expenseCat = TransactionCategory::where('parent_type', 'expense')->first();

        if (!$cash) {
            return;
        }

        // Sample income
        if ($incomeCat) {
            Transaction::updateOrCreate(
                ['name' => 'Setoran Penjualan'],
                [
                    'date' => now()->toDateString(),
                    'transaction_category_id' => $incomeCat->id,
                    'cash_id' => $cash->id,
                    'amount' => 250000,
                    'description' => 'Setoran harian dari penjualan',
                    'image' => null,
                ]
            );
        }

        // Sample expense
        if ($expenseCat) {
            Transaction::updateOrCreate(
                ['name' => 'Biaya Operasional'],
                [
                    'date' => now()->toDateString(),
                    'transaction_category_id' => $expenseCat->id,
                    'cash_id' => $cash->id,
                    'amount' => -50000,
                    'description' => 'Pengeluaran operasional',
                    'image' => null,
                ]
            );
        }
    }
}
