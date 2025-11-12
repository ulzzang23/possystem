<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'image' => null,
                'banner' => null,
                'about' => 'Admin default',
                'description' => 'Default admin user',
                'address' => null,
                'phone_number' => null,
                'wa_number' => null,
                'status' => true,
                'status_display' => true,
            ]
        );
    }
}
