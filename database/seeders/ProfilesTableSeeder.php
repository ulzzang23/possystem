<?php

namespace Database\Seeders;

use App\Models\Profile;
use Illuminate\Database\Seeder;

class ProfilesTableSeeder extends Seeder
{
    public function run(): void
    {
        Profile::updateOrCreate(
            ['profile_name' => 'Toko Contoh'],
            [
                'alias' => 'Contoh',
                'identity_number' => 'NPWP-123456789',
                'address' => 'Jl. Mawar No.1',
                'phone_number' => '021-111222',
                'whatsapp_number' => '08123456789',
                'email' => 'halo@tokocontoh.test',
                'website' => 'https://tokocontoh.test',
                'description_1' => 'Deskripsi 1',
                'description_2' => 'Deskripsi 2',
                'description_3' => 'Deskripsi 3',
                'logo' => null,
                'logo_dark' => null,
                'favicon' => null,
                'banner' => null,
                'login_background' => null,
                'theme' => 'light',
                'theme_color' => '#2563eb',
                'boxed_layout' => false,
                'sidebar_type' => 'default',
                'card_border' => true,
                'direction' => 'ltr',
                'embed_youtube' => null,
                'embed_map' => null,
                'keyword' => 'toko,contoh',
                'keyword_description' => 'Profil toko contoh',
            ]
        );
    }
}
