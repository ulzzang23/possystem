<?php

namespace Database\Seeders;

use App\Models\CustomerCategory;
use Illuminate\Database\Seeder;

class CustomerCategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Umum',
            'Grosir',
            'Member',
        ];

        foreach ($categories as $name) {
            CustomerCategory::updateOrCreate(['name' => $name], ['name' => $name]);
        }
    }
}
