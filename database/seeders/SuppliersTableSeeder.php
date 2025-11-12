<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SuppliersTableSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'PT Sumber Makmur', 'email' => 'sales@sumbermakmur.test', 'phone' => '021-998877', 'address' => 'Jakarta'],
            ['name' => 'CV Sejahtera', 'email' => 'contact@sejahtera.test', 'phone' => '021-887766', 'address' => 'Bandung'],
        ];

        foreach ($suppliers as $data) {
            Supplier::updateOrCreate(
                ['email' => $data['email']],
                $data
            );
        }
    }
}
