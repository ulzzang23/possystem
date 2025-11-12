<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Models\SocialMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SocialMediaController extends Controller
{
    protected function storeImageIfBase64(?string $value): ?string
    {
        if (empty($value)) return null;
        if (!str_starts_with($value, 'data:image/')) return $value; // keep URL/path
        if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $value, $m)) {
            $ext = strtolower($m[1]);
            $bin = base64_decode($m[2]);
            $filename = 'social-medias/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
            Storage::disk('public')->put($filename, $bin);
            return Storage::url($filename);
        }
        return null;
    }

    public function index(Request $request)
    {
        $profile = Profile::query()->first();
        $socials = SocialMedia::orderBy('name')->paginate(15);
        return view('admin.social-media.index', compact('profile','socials'));
    }

    public function create()
    {
        $profile = Profile::query()->first();
        return view('admin.social-media.create', compact('profile'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'profile_id' => 'nullable|exists:profiles,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'image' => 'nullable|string',
        ]);
        $data['image'] = $this->storeImageIfBase64($data['image'] ?? null);
        if (empty($data['profile_id'])) {
            $data['profile_id'] = optional(Profile::query()->first())->id;
        }
        SocialMedia::create($data);
        return redirect()->route('admin.social-media.index')->with('success','Social media added');
    }

    public function edit(SocialMedia $social_medium)
    {
        $profile = Profile::query()->first();
        return view('admin.social-media.edit', ['profile'=>$profile,'social'=>$social_medium]);
    }

    public function update(Request $request, SocialMedia $social_medium)
    {
        $data = $request->validate([
            'profile_id' => 'nullable|exists:profiles,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'image' => 'nullable|string',
        ]);
        if (!empty($data['image'])) {
            $data['image'] = $this->storeImageIfBase64($data['image']);
        }
        $social_medium->update($data);
        return redirect()->route('admin.social-media.index')->with('success','Social media updated');
    }

    public function destroy(SocialMedia $social_medium)
    {
        $social_medium->delete();
        return redirect()->route('admin.social-media.index')->with('success','Social media deleted');
    }
}
