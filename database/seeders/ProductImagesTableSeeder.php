<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;

class ProductImagesTableSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        foreach ($products as $product) {
            // Create up to 2 images per product as sample
            for ($i = 1; $i <= 2; $i++) {
                ProductImage::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'sort_order' => $i,
                    ],
                    [
                        'image' => "images/products/{$product->id}-{$i}.jpg",
                        'description' => "Gambar {$i} untuk {$product->name}",
                        'sort_order' => $i,
                    ]
                );
            }
        }
    }
}
