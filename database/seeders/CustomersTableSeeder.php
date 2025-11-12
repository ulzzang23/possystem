<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\CustomerCategory;
use Illuminate\Database\Seeder;

class CustomersTableSeeder extends Seeder
{
    public function run(): void
    {
        $category = CustomerCategory::where('name', 'Umum')->first() ?? CustomerCategory::first();
        $customers = [
            ['name' => 'PT Nusantara Jaya', 'email' => 'contact@nusantara.test', 'phone' => '021-123456', 'customer_category_id' => $category?->id],
            ['name' => 'CV Maju Bersama', 'email' => 'info@majubersama.test', 'phone' => '021-654321', 'customer_category_id' => $category?->id],
            ['name' => 'Budi', 'email' => 'budi@example.com', 'phone' => '081234567890', 'customer_category_id' => $category?->id],
        ];

        foreach ($customers as $data) {
            Customer::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
