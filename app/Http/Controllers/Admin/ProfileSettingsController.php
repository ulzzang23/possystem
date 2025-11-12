<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileSettingsController extends Controller
{
    protected function storeImageIfBase64(?string $value, string $dir): ?string
    {
        if (empty($value)) return null;
        if (!str_starts_with($value, 'data:image/')) return $value; // keep URL/path
        if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $value, $m)) {
            $ext = strtolower($m[1]);
            $bin = base64_decode($m[2]);
            $filename = $dir.'/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
            Storage::disk('public')->put($filename, $bin);
            return Storage::url($filename);
        }
        return null;
    }

    public function index(Request $request)
    {
        $profile = Profile::query()->first();
        if (!$profile) { $profile = new Profile(); }
        return view('admin.profile.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'profile_name' => 'nullable|string|max:255',
            'alias' => 'nullable|string|max:255',
            'identity_number' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'phone_number' => 'nullable|string|max:100',
            'whatsapp_number' => 'nullable|string|max:100',
            'email' => 'nullable|email',
            'website' => 'nullable|string|max:255',
            'description_1' => 'nullable|string',
            'description_2' => 'nullable|string',
            'description_3' => 'nullable|string',
            'logo' => 'nullable|string',
            'logo_dark' => 'nullable|string',
            'favicon' => 'nullable|string',
            'banner' => 'nullable|string',
            'login_background' => 'nullable|string',
            'theme' => 'nullable|string|max:50',
            'theme_color' => 'nullable|string|max:50',
            'boxed_layout' => 'nullable|boolean',
            'sidebar_type' => 'nullable|string|max:50',
            'card_border' => 'nullable|boolean',
            'direction' => 'nullable|string|max:10',
            'embed_youtube' => 'nullable|string',
            'embed_map' => 'nullable|string',
            'keyword' => 'nullable|string',
            'keyword_description' => 'nullable|string',
        ]);

        $profile = Profile::query()->first();
        if (!$profile) { $profile = new Profile(); }

        // Handle base64 images (or keep URL)
        $data['logo'] = $this->storeImageIfBase64($data['logo'] ?? null, 'profile');
        $data['logo_dark'] = $this->storeImageIfBase64($data['logo_dark'] ?? null, 'profile');
        $data['favicon'] = $this->storeImageIfBase64($data['favicon'] ?? null, 'profile');
        $data['banner'] = $this->storeImageIfBase64($data['banner'] ?? null, 'profile');
        $data['login_background'] = $this->storeImageIfBase64($data['login_background'] ?? null, 'profile');

        $profile->fill($data);
        $profile->save();

        return redirect()->route('admin.profile.index')->with('success', 'Profile updated');
    }
}
