<?php

namespace Database\Seeders;

use App\Models\TransactionCategory;
use Illuminate\Database\Seeder;

class TransactionCategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Penjualan', 'parent_type' => 'income', 'description' => 'Penerimaan dari penjualan'],
            ['name' => 'Pembelian', 'parent_type' => 'expense', 'description' => 'Pengeluaran untuk pembelian'],
            ['name' => 'Operasional', 'parent_type' => 'expense', 'description' => 'Biaya operasional'],
        ];

        foreach ($categories as $data) {
            TransactionCategory::updateOrCreate(
                ['name' => $data['name']],
                $data
            );
        }
    }
}
