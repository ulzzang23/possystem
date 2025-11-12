<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\UsersTableSeeder;
use Database\Seeders\CategoriesTableSeeder;
use Database\Seeders\ProductsTableSeeder;
use Database\Seeders\UnitsTableSeeder;
use Database\Seeders\ProductImagesTableSeeder;
use Database\Seeders\ProductUnitsTableSeeder;
use Database\Seeders\CustomersTableSeeder;
use Database\Seeders\CustomerCategoriesTableSeeder;
use Database\Seeders\SuppliersTableSeeder;
use Database\Seeders\OrdersTableSeeder;
use Database\Seeders\OrderItemsTableSeeder;
use Database\Seeders\CashesTableSeeder;
use Database\Seeders\PurchasesTableSeeder;
use Database\Seeders\TransactionCategoriesTableSeeder;
use Database\Seeders\TransactionsTableSeeder;
use Database\Seeders\ProfitLossesTableSeeder;
use Database\Seeders\AdjustmentsTableSeeder;
use Database\Seeders\AdjustmentDetailsTableSeeder;
use Database\Seeders\StockOpnamesTableSeeder;
use Database\Seeders\StockOpnameDetailsTableSeeder;
use Database\Seeders\LogHistoriesTableSeeder;
use Database\Seeders\ProfilesTableSeeder;
use Database\Seeders\SocialMediasTableSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CashesTableSeeder::class,
            TransactionCategoriesTableSeeder::class,
            UnitsTableSeeder::class,
            UsersTableSeeder::class,
            CategoriesTableSeeder::class,
            ProductsTableSeeder::class,
            ProductUnitsTableSeeder::class,
            ProductImagesTableSeeder::class,
            AdjustmentsTableSeeder::class,
            AdjustmentDetailsTableSeeder::class,
            StockOpnamesTableSeeder::class,
            StockOpnameDetailsTableSeeder::class,
            CustomerCategoriesTableSeeder::class,
            CustomersTableSeeder::class,
            OrdersTableSeeder::class,
            OrderItemsTableSeeder::class,
            TransactionsTableSeeder::class,
            PurchasesTableSeeder::class,
            ProfitLossesTableSeeder::class,
            SuppliersTableSeeder::class,
            ProfilesTableSeeder::class,
            SocialMediasTableSeeder::class,
            LogHistoriesTableSeeder::class,
        ]);
    }
}
