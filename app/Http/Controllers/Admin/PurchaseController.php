<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $supplierId = $request->filled('supplier_id') ? (int) $request->input('supplier_id') : null;
        $status = $request->input('status');
        $typePayment = $request->input('type_payment');
        $from = $request->input('from');
        $to = $request->input('to');

        $purchases = Purchase::with(['supplier'])
            ->when($q, fn($qr) => $qr->where('purchase_number', 'like', "%{$q}%"))
            ->when($supplierId, fn($qr) => $qr->where('supplier_id', $supplierId))
            ->when($status, fn($qr) => $qr->where('status', $status))
            ->when($typePayment, fn($qr) => $qr->where('type_payment', $typePayment))
            ->when($from, fn($qr) => $qr->whereDate('purchase_date', '>=', $from))
            ->when($to, fn($qr) => $qr->whereDate('purchase_date', '<=', $to))
            ->orderByDesc('purchase_date')
            ->paginate(12)
            ->withQueryString();

        $suppliers = Supplier::orderBy('name')->get();

        return view('admin.purchases.index', compact('purchases', 'suppliers', 'q', 'supplierId', 'status', 'typePayment', 'from', 'to'));
    }

    public function create()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::where('status_active', 1)->orderBy('name')->limit(50)->get();
        return view('admin.purchases.create', compact('suppliers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'purchase_date' => 'nullable|date',
            'purchase_number' => 'nullable|string|max:100',
            'supplier_id' => 'required|exists:suppliers,id',
            'type_payment' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.purchase_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data) {
            $total = 0;
            foreach ($data['items'] as $it) {
                $total += (float)$it['purchase_price'] * (float)$it['quantity'];
            }

            $imagePath = $data['image'] ?? null;
            if (!empty($imagePath) && str_starts_with($imagePath, 'data:image/')) {
                if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $imagePath, $m)) {
                    $ext = strtolower($m[1]);
                    $bin = base64_decode($m[2]);
                    $filename = 'purchases/'.uniqid('', true).'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                    Storage::disk('public')->put($filename, $bin);
                    $imagePath = Storage::url($filename);
                }
            }

            $purchase = Purchase::create([
                'purchase_date' => $data['purchase_date'] ?? now(),
                'purchase_number' => $data['purchase_number'] ?? ('PO-' . now()->format('Ymd-His')),
                'supplier_id' => $data['supplier_id'],
                'total_cost' => $total,
                'status' => $data['status'] ?? 'unpaid',
                'description' => $data['description'] ?? null,
                'type_payment' => $data['type_payment'] ?? null,
                'image' => $imagePath,
            ]);

            foreach ($data['items'] as $it) {
                $qty = (float)$it['quantity'];
                $price = (float)$it['purchase_price'];
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => (int)$it['product_id'],
                    'quantity' => $qty,
                    'purchase_price' => $price,
                    'total_price' => $qty * $price,
                ]);
            }

            return redirect()->route('admin.purchases.show', $purchase)->with('success', 'Purchase created');
        });
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['supplier', 'items.product']);
        return view('admin.purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        $purchase->load(['items.product']);
        $suppliers = Supplier::orderBy('name')->get();
        $products = Product::where('status_active', 1)->orderBy('name')->limit(50)->get();
        return view('admin.purchases.edit', compact('purchase', 'suppliers', 'products'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $data = $request->validate([
            'purchase_date' => 'nullable|date',
            'purchase_number' => 'nullable|string|max:100',
            'supplier_id' => 'required|exists:suppliers,id',
            'type_payment' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.purchase_price' => 'required|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data, $purchase) {
            $total = 0;
            foreach ($data['items'] as $it) {
                $total += (float)$it['purchase_price'] * (float)$it['quantity'];
            }

            $imagePath = $data['image'] ?? $purchase->image;
            if (!empty($data['image']) && str_starts_with($data['image'], 'data:image/')) {
                if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $data['image'], $m)) {
                    $ext = strtolower($m[1]);
                    $bin = base64_decode($m[2]);
                    $filename = 'purchases/'.uniqid('', true).'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                    Storage::disk('public')->put($filename, $bin);
                    $imagePath = Storage::url($filename);
                }
            }

            $purchase->update([
                'purchase_date' => $data['purchase_date'] ?? $purchase->purchase_date,
                'purchase_number' => $data['purchase_number'] ?? $purchase->purchase_number,
                'supplier_id' => $data['supplier_id'],
                'total_cost' => $total,
                'status' => $data['status'] ?? $purchase->status,
                'description' => $data['description'] ?? null,
                'type_payment' => $data['type_payment'] ?? null,
                'image' => $imagePath,
            ]);

            $purchase->items()->delete();
            foreach ($data['items'] as $it) {
                $qty = (float)$it['quantity'];
                $price = (float)$it['purchase_price'];
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => (int)$it['product_id'],
                    'quantity' => $qty,
                    'purchase_price' => $price,
                    'total_price' => $qty * $price,
                ]);
            }

            return redirect()->route('admin.purchases.show', $purchase)->with('success', 'Purchase updated');
        });
    }

    public function destroy(Purchase $purchase)
    {
        return DB::transaction(function () use ($purchase) {
            $purchase->items()->delete();
            $purchase->delete();
            return redirect()->route('admin.purchases.index')->with('success', 'Purchase deleted');
        });
    }
}
