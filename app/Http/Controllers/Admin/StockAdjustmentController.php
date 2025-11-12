<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Adjustment;
use App\Models\AdjustmentDetail;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StockAdjustmentController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $productId = $request->filled('product_id') ? (int) $request->input('product_id') : null;
        $from = $request->input('from');
        $to = $request->input('to');
        $user = $request->input('user');

        $adjustments = Adjustment::query()
            ->with(['details' => fn($q) => $q->with('product')])
            ->when($q, fn($qr) => $qr->where(fn($w)=>$w->where('adjustment_number','like',"%{$q}%")->orWhere('description','like',"%{$q}%")))
            ->when($from, fn($qr)=>$qr->whereDate('adjustment_date','>=',$from))
            ->when($to, fn($qr)=>$qr->whereDate('adjustment_date','<=',$to))
            ->when($productId, fn($qr)=>$qr->whereHas('details', fn($d)=>$d->where('product_id',$productId)))
            ->when($user, function($qr) use ($user){
                if (Schema::hasColumn((new Adjustment)->getTable(), 'user_id')) {
                    $qr->where('user_id', $user);
                } elseif (Schema::hasColumn((new Adjustment)->getTable(), 'created_by')) {
                    $qr->where('created_by', $user);
                }
            })
            ->orderByDesc('adjustment_date')
            ->paginate(15)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        return view('admin.stock-adjustments.index', compact('adjustments','q','productId','from','to','user','products'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('admin.stock-adjustments.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'adjustment_date' => 'required|date',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.quantity' => 'required|numeric',
            'details.*.reason' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($data) {
            $imagePath = $data['image'] ?? null;
            if (!empty($imagePath) && str_starts_with($imagePath, 'data:image/')) {
                if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $imagePath, $m)) {
                    $ext = strtolower($m[1]); $bin = base64_decode($m[2]);
                    $filename = 'stock-adjustments/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                    Storage::disk('public')->put($filename, $bin);
                    $imagePath = Storage::url($filename);
                }
            }

            $total = 0;
            $adj = Adjustment::create([
                'adjustment_number' => 'ADJ-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(4)),
                'adjustment_date' => $data['adjustment_date'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
                'total' => 0,
            ]);

            foreach ($data['details'] as $row) {
                $product = Product::lockForUpdate()->find($row['product_id']);
                $qty = (float)$row['quantity'];
                $total += abs($qty);

                AdjustmentDetail::create([
                    'adjustment_id' => $adj->id,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'product_code' => $product->product_code ?? null,
                    'quantity' => $qty,
                    'reason' => $row['reason'] ?? null,
                ]);

                if (Schema::hasColumn((new Product)->getTable(), 'base_stock')) {
                    $product->base_stock = (float)$product->base_stock + $qty;
                    $product->save();
                }
            }

            $adj->update(['total' => $total]);

            return redirect()->route('admin.stock-adjustments.index')->with('success', 'Adjustment created');
        });
    }

    public function show(Adjustment $stock_adjustment)
    {
        $adjustment = $stock_adjustment->load(['details.product']);
        return view('admin.stock-adjustments.show', compact('adjustment'));
    }

    public function edit(Adjustment $stock_adjustment)
    {
        $adjustment = $stock_adjustment->load(['details.product']);
        $products = Product::orderBy('name')->get();
        return view('admin.stock-adjustments.edit', compact('adjustment','products'));
    }

    public function update(Request $request, Adjustment $stock_adjustment)
    {
        $data = $request->validate([
            'adjustment_date' => 'required|date',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.quantity' => 'required|numeric',
            'details.*.reason' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($data, $stock_adjustment) {
            $adjustment = $stock_adjustment->load('details');

            foreach ($adjustment->details as $d) {
                $product = Product::lockForUpdate()->find($d->product_id);
                if (Schema::hasColumn((new Product)->getTable(), 'base_stock')) {
                    $product->base_stock = (float)$product->base_stock - (float)$d->quantity;
                    $product->save();
                }
                $d->delete();
            }

            $imagePath = $adjustment->image;
            if (!empty($data['image'])) {
                $imagePath = $data['image'];
                if (str_starts_with($imagePath, 'data:image/')) {
                    if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $imagePath, $m)) {
                        $ext = strtolower($m[1]); $bin = base64_decode($m[2]);
                        $filename = 'stock-adjustments/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                        Storage::disk('public')->put($filename, $bin);
                        $imagePath = Storage::url($filename);
                    }
                }
            }

            $total = 0;
            $adjustment->update([
                'adjustment_date' => $data['adjustment_date'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
            ]);

            foreach ($data['details'] as $row) {
                $product = Product::lockForUpdate()->find($row['product_id']);
                $qty = (float)$row['quantity'];
                $total += abs($qty);

                AdjustmentDetail::create([
                    'adjustment_id' => $adjustment->id,
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'product_code' => $product->product_code ?? null,
                    'quantity' => $qty,
                    'reason' => $row['reason'] ?? null,
                ]);

                if (Schema::hasColumn((new Product)->getTable(), 'base_stock')) {
                    $product->base_stock = (float)$product->base_stock + $qty;
                    $product->save();
                }
            }

            $adjustment->update(['total' => $total]);

            return redirect()->route('admin.stock-adjustments.index')->with('success', 'Adjustment updated');
        });
    }

    public function destroy(Adjustment $stock_adjustment)
    {
        return DB::transaction(function () use ($stock_adjustment) {
            $adjustment = $stock_adjustment->load('details');
            foreach ($adjustment->details as $d) {
                $product = Product::lockForUpdate()->find($d->product_id);
                if (Schema::hasColumn((new Product)->getTable(), 'base_stock')) {
                    $product->base_stock = (float)$product->base_stock - (float)$d->quantity;
                    $product->save();
                }
                $d->delete();
            }
            $adjustment->delete();
            return redirect()->route('admin.stock-adjustments.index')->with('success', 'Adjustment deleted');
        });
    }
}
