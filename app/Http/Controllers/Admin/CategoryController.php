<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q');
        $categories = Category::when($q, function ($qr) use ($q) {
                $qr->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%");
                });
            })
            ->withCount('products')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'q'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:categories,name',
            'slug' => 'nullable|string|max:180|unique:categories,slug',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'position' => 'nullable|integer',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image/')) {
            if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $data['image'], $m)) {
                $ext = strtolower($m[1]);
                $bin = base64_decode($m[2]);
                $filename = 'categories/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                Storage::disk('public')->put($filename, $bin);
                $data['image'] = Storage::url($filename);
            }
        }
        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category created');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150|unique:categories,name,' . $category->id,
            'slug' => 'nullable|string|max:180|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'position' => 'nullable|integer',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image/')) {
            if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $data['image'], $m)) {
                $ext = strtolower($m[1]);
                $bin = base64_decode($m[2]);
                $filename = 'categories/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                Storage::disk('public')->put($filename, $bin);
                $data['image'] = Storage::url($filename);
            }
        }
        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted');
    }
}
