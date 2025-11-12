<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q');
        $categoryId = $request->integer('category_id');

        $products = Product::with('category')
            ->when($q, function ($qr) use ($q) {
                $qr->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('product_code', 'like', "%{$q}%")
                      ->orWhere('barcode', 'like', "%{$q}%");
                });
            })
            ->when($categoryId, fn($qr) => $qr->where('category_id', $categoryId))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories', 'q', 'categoryId'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug',
            'product_code' => 'nullable|string|max:100|unique:products,product_code',
            'barcode' => 'nullable|string|max:100|unique:products,barcode',
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'status_active' => 'nullable|boolean',
            'status_discount' => 'nullable|boolean',
            'status_display' => 'nullable|boolean',
            'note' => 'nullable|string',
            'position' => 'nullable|integer',
            'reminder' => 'nullable|string',
            'link' => 'nullable|string',
            'expire_date' => 'nullable|date',
            'base_unit_id' => 'nullable|integer',
            'base_stock' => 'nullable|numeric',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image/')) {
            if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $data['image'], $m)) {
                $ext = strtolower($m[1]);
                $bin = base64_decode($m[2]);
                $filename = 'products/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                Storage::disk('public')->put($filename, $bin);
                $data['image'] = Storage::url($filename);
            }
        }
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories')); // return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:products,slug,' . $product->id,
            'product_code' => 'nullable|string|max:100|unique:products,product_code,' . $product->id,
            'barcode' => 'nullable|string|max:100|unique:products,barcode,' . $product->id,
            'category_id' => 'nullable|exists:categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'status_active' => 'nullable|boolean',
            'status_discount' => 'nullable|boolean',
            'status_display' => 'nullable|boolean',
            'note' => 'nullable|string',
            'position' => 'nullable|integer',
            'reminder' => 'nullable|string',
            'link' => 'nullable|string',
            'expire_date' => 'nullable|date',
            'base_unit_id' => 'nullable|integer',
            'base_stock' => 'nullable|numeric',
        ]);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        if (!empty($data['image']) && str_starts_with($data['image'], 'data:image/')) {
            if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $data['image'], $m)) {
                $ext = strtolower($m[1]);
                $bin = base64_decode($m[2]);
                $filename = 'products/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                Storage::disk('public')->put($filename, $bin);
                $data['image'] = Storage::url($filename);
            }
        }
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted');
    }
}
