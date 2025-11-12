<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategoriesTableSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Makanan', 'description' => 'Kategori makanan'],
            ['name' => 'Minuman', 'description' => 'Kategori minuman'],
            ['name' => 'Obat', 'description' => 'Kategori obat-obatan'],
        ];

        foreach ($items as $i => $data) {
            Category::updateOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'name' => $data['name'],
                    'slug' => Str::slug($data['name']),
                    'description' => $data['description'],
                    'image' => null,
                    'position' => $i + 1,
                ]
            );
        }
    }
}
