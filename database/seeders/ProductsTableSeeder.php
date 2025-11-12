<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $category = Category::first();
        $unit = Unit::where('name', 'pcs')->first() ?? Unit::first();

        $items = [
            [
                'name' => 'Produk A',
                'product_code' => 'PRD-A',
                'barcode' => '1234567890123',
                'description' => 'Deskripsi produk A',
                'status_active' => true,
                'status_discount' => false,
                'status_display' => true,
                'position' => 1,
            ],
            [
                'name' => 'Produk B',
                'product_code' => 'PRD-B',
                'barcode' => '2345678901234',
                'description' => 'Deskripsi produk B',
                'status_active' => true,
                'status_discount' => true,
                'status_display' => true,
                'position' => 2,
            ],
        ];

        foreach ($items as $data) {
            Product::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                array_merge($data, [
                    'slug' => Str::slug($data['name']),
                    'category_id' => $category?->id,
                    'image' => null,
                    'note' => null,
                    'reminder' => 0,
                    'link' => null,
                    'expire_date' => null,
                    'sold' => 0,
                    'base_unit_id' => $unit?->id,
                    'base_stock' => 0,
                ])
            );
        }
    }
}
