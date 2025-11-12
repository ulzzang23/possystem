<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $customerId = $request->filled('customer_id') ? (int) $request->input('customer_id') : null;
        $typePayment = $request->input('type_payment');
        $from = $request->input('from');
        $to = $request->input('to');

        $orders = Order::with(['customer'])
            ->when($q, fn($qr) => $qr->where('order_number', 'like', "%{$q}%"))
            ->when($customerId, fn($qr) => $qr->where('customer_id', $customerId))
            ->when($typePayment, fn($qr) => $qr->where('type_payment', $typePayment))
            ->when($from, fn($qr) => $qr->whereDate('order_date', '>=', $from))
            ->when($to, fn($qr) => $qr->whereDate('order_date', '<=', $to))
            ->orderByDesc('order_date')
            ->paginate(12)
            ->withQueryString();

        $customers = Customer::orderBy('name')->get();

        return view('admin.sales.index', compact('orders', 'customers', 'q', 'customerId', 'typePayment', 'from', 'to'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('status_active', 1)->orderBy('name')->limit(50)->get();
        return view('admin.sales.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'order_date' => 'nullable|date',
            'order_number' => 'nullable|string|max:100',
            'customer_id' => 'nullable|exists:customers,id',
            'type_payment' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.order_price' => 'required|numeric|min:0',
            'percent_discount' => 'nullable|numeric|min:0',
            'amount_discount' => 'nullable|numeric|min:0',
            'input_payment' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data) {
            $subtotal = 0;
            foreach ($data['items'] as $it) {
                $subtotal += (float)$it['order_price'] * (float)$it['quantity'];
            }

            $percentDiscount = (float)($data['percent_discount'] ?? 0);
            $amountDiscount = (float)($data['amount_discount'] ?? 0);
            $percentValue = $percentDiscount > 0 ? ($subtotal * ($percentDiscount / 100.0)) : 0;
            $totalBefore = $subtotal;
            $totalCost = max(0, $subtotal - $percentValue - $amountDiscount);
            $inputPayment = (float)($data['input_payment'] ?? 0);
            $returnPayment = max(0, $inputPayment - $totalCost);
            $status = $inputPayment >= $totalCost ? 'paid' : 'unpaid';

            $order = Order::create([
                'order_date' => $data['order_date'] ?? now(),
                'order_number' => $data['order_number'] ?? ('SO-' . now()->format('Ymd-His')),
                'customer_id' => $data['customer_id'] ?? null,
                'total_cost_before' => $totalBefore,
                'percent_discount' => $percentDiscount,
                'amount_discount' => $amountDiscount,
                'input_payment' => $inputPayment,
                'return_payment' => $returnPayment,
                'total_cost' => $totalCost,
                'status' => $status,
                'description' => $data['description'] ?? null,
                'type_payment' => $data['type_payment'] ?? null,
            ]);

            foreach ($data['items'] as $it) {
                $qty = (float)$it['quantity'];
                $price = (float)$it['order_price'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => (int)$it['product_id'],
                    'quantity' => $qty,
                    'order_price' => $price,
                    'total_price' => $qty * $price,
                ]);
            }

            return redirect()->route('admin.sales.show', $order)->with('success', 'Sale created');
        });
    }

    public function show(Order $sale)
    {
        $sale->load(['customer', 'items.product']);
        return view('admin.sales.show', compact('sale'));
    }

    public function edit(Order $sale)
    {
        $sale->load(['items.product']);
        $customers = Customer::orderBy('name')->get();
        $products = Product::where('status_active', 1)->orderBy('name')->limit(50)->get();
        return view('admin.sales.edit', compact('sale', 'customers', 'products'));
    }

    public function update(Request $request, Order $sale)
    {
        $data = $request->validate([
            'order_date' => 'nullable|date',
            'order_number' => 'nullable|string|max:100',
            'customer_id' => 'nullable|exists:customers,id',
            'type_payment' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.order_price' => 'required|numeric|min:0',
            'percent_discount' => 'nullable|numeric|min:0',
            'amount_discount' => 'nullable|numeric|min:0',
            'input_payment' => 'nullable|numeric|min:0',
        ]);

        return DB::transaction(function () use ($data, $sale) {
            $subtotal = 0;
            foreach ($data['items'] as $it) {
                $subtotal += (float)$it['order_price'] * (float)$it['quantity'];
            }

            $percentDiscount = (float)($data['percent_discount'] ?? 0);
            $amountDiscount = (float)($data['amount_discount'] ?? 0);
            $percentValue = $percentDiscount > 0 ? ($subtotal * ($percentDiscount / 100.0)) : 0;
            $totalBefore = $subtotal;
            $totalCost = max(0, $subtotal - $percentValue - $amountDiscount);
            $inputPayment = (float)($data['input_payment'] ?? 0);
            $returnPayment = max(0, $inputPayment - $totalCost);
            $status = $inputPayment >= $totalCost ? 'paid' : 'unpaid';

            $sale->update([
                'order_date' => $data['order_date'] ?? $sale->order_date,
                'order_number' => $data['order_number'] ?? $sale->order_number,
                'customer_id' => $data['customer_id'] ?? null,
                'total_cost_before' => $totalBefore,
                'percent_discount' => $percentDiscount,
                'amount_discount' => $amountDiscount,
                'input_payment' => $inputPayment,
                'return_payment' => $returnPayment,
                'total_cost' => $totalCost,
                'status' => $status,
                'description' => $data['description'] ?? null,
                'type_payment' => $data['type_payment'] ?? null,
            ]);

            // replace items
            $sale->items()->delete();
            foreach ($data['items'] as $it) {
                $qty = (float)$it['quantity'];
                $price = (float)$it['order_price'];
                OrderItem::create([
                    'order_id' => $sale->id,
                    'product_id' => (int)$it['product_id'],
                    'quantity' => $qty,
                    'order_price' => $price,
                    'total_price' => $qty * $price,
                ]);
            }

            return redirect()->route('admin.sales.show', $sale)->with('success', 'Sale updated');
        });
    }

    public function destroy(Order $sale)
    {
        return DB::transaction(function () use ($sale) {
            $sale->items()->delete();
            $sale->delete();
            return redirect()->route('admin.sales.index')->with('success', 'Sale deleted');
        });
    }

    public function receipt(Order $sale)
    {
        $sale->load(['customer', 'items.product']);
        return view('admin.sales.receipt', compact('sale'));
    }
}
