<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\SocialMedia;
use Illuminate\Database\Seeder;

class SocialMediasTableSeeder extends Seeder
{
    public function run(): void
    {
        $profile = Profile::first();
        if (!$profile) {
            return;
        }

        $items = [
            ['name' => 'Facebook', 'description' => 'Halaman Facebook resmi', 'link' => 'https://facebook.com/tokocontoh', 'image' => null],
            ['name' => 'Instagram', 'description' => 'Akun Instagram resmi', 'link' => 'https://instagram.com/tokocontoh', 'image' => null],
            ['name' => 'YouTube', 'description' => 'Channel YouTube', 'link' => 'https://youtube.com/@tokocontoh', 'image' => null],
        ];

        foreach ($items as $data) {
            SocialMedia::updateOrCreate(
                ['profile_id' => $profile->id, 'name' => $data['name']],
                array_merge($data, ['profile_id' => $profile->id])
            );
        }
    }
}
