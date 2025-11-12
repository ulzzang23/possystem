<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use App\Models\Adjustment;
use App\Models\AdjustmentDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $productId = $request->filled('product_id') ? (int) $request->input('product_id') : null;
        $from = $request->input('from');
        $to = $request->input('to');
        $user = $request->input('user');

        $opnames = StockOpname::query()
            ->with(['details' => fn($q) => $q->with('product')])
            ->when($q, fn($qr) => $qr->where(fn($w)=>$w->where('opname_number','like',"%{$q}%")->orWhere('description','like',"%{$q}%")))
            ->when($from, fn($qr)=>$qr->whereDate('opname_date','>=',$from))
            ->when($to, fn($qr)=>$qr->whereDate('opname_date','<=',$to))
            ->when($productId, fn($qr)=>$qr->whereHas('details', fn($d)=>$d->where('product_id',$productId)))
            ->when($user, function($qr) use ($user){
                if (Schema::hasColumn((new StockOpname)->getTable(), 'user_id')) {
                    $qr->where('user_id', $user);
                } elseif (Schema::hasColumn((new StockOpname)->getTable(), 'created_by')) {
                    $qr->where('created_by', $user);
                }
            })
            ->orderByDesc('opname_date')
            ->paginate(15)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        return view('admin.stock-opname.index', compact('opnames','q','productId','from','to','user','products'));
    }

    public function create()
    {
        $products = Product::orderBy('name')->get();
        return view('admin.stock-opname.create', compact('products'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'opname_date' => 'required|date',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.system_stock' => 'required|numeric',
            'details.*.physical_stock' => 'required|numeric',
            'details.*.description_detail' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($data) {
            $imagePath = $data['image'] ?? null;
            if (!empty($imagePath) && str_starts_with($imagePath, 'data:image/')) {
                if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $imagePath, $m)) {
                    $ext = strtolower($m[1]); $bin = base64_decode($m[2]);
                    $filename = 'stock-opname/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                    Storage::disk('public')->put($filename, $bin);
                    $imagePath = Storage::url($filename);
                }
            }

            $opname = StockOpname::create([
                'opname_number' => 'OPN-'.now()->format('Ymd-His').'-'.Str::upper(Str::random(4)),
                'opname_date' => $data['opname_date'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
            ]);

            foreach ($data['details'] as $row) {
                $system = (float)$row['system_stock'];
                $physical = (float)$row['physical_stock'];
                $diff = $physical - $system;

                StockOpnameDetail::create([
                    'stock_opname_id' => $opname->id,
                    'product_id' => $row['product_id'],
                    'system_stock' => $system,
                    'physical_stock' => $physical,
                    'difference' => $diff,
                    'description_detail' => $row['description_detail'] ?? null,
                ]);
            }

            return redirect()->route('admin.stock-opname.index')->with('success', 'Stock opname created');
        });
    }

    public function show(StockOpname $stock_opname)
    {
        $opname = $stock_opname->load(['details.product']);
        return view('admin.stock-opname.show', compact('opname'));
    }

    public function edit(StockOpname $stock_opname)
    {
        $opname = $stock_opname->load(['details.product']);
        $products = Product::orderBy('name')->get();
        return view('admin.stock-opname.edit', compact('opname','products'));
    }

    public function update(Request $request, StockOpname $stock_opname)
    {
        $data = $request->validate([
            'opname_date' => 'required|date',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'details' => 'required|array|min:1',
            'details.*.product_id' => 'required|exists:products,id',
            'details.*.system_stock' => 'required|numeric',
            'details.*.physical_stock' => 'required|numeric',
            'details.*.description_detail' => 'nullable|string|max:255',
        ]);

        return DB::transaction(function () use ($data, $stock_opname) {
            $opname = $stock_opname->load('details');

            foreach ($opname->details as $d) { $d->delete(); }

            $imagePath = $opname->image;
            if (!empty($data['image'])) {
                $imagePath = $data['image'];
                if (str_starts_with($imagePath, 'data:image/')) {
                    if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $imagePath, $m)) {
                        $ext = strtolower($m[1]); $bin = base64_decode($m[2]);
                        $filename = 'stock-opname/'.Str::uuid().'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                        Storage::disk('public')->put($filename, $bin);
                        $imagePath = Storage::url($filename);
                    }
                }
            }

            $opname->update([
                'opname_date' => $data['opname_date'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
            ]);

            foreach ($data['details'] as $row) {
                $system = (float)$row['system_stock'];
                $physical = (float)$row['physical_stock'];
                $diff = $physical - $system;
                StockOpnameDetail::create([
                    'stock_opname_id' => $opname->id,
                    'product_id' => $row['product_id'],
                    'system_stock' => $system,
                    'physical_stock' => $physical,
                    'difference' => $diff,
                    'description_detail' => $row['description_detail'] ?? null,
                ]);
            }

            return redirect()->route('admin.stock-opname.index')->with('success', 'Stock opname updated');
        });
    }

    public function destroy(StockOpname $stock_opname)
    {
        return DB::transaction(function () use ($stock_opname) {
            $opname = $stock_opname->load('details');
            foreach ($opname->details as $d) { $d->delete(); }
            $opname->delete();
            return redirect()->route('admin.stock-opname.index')->with('success', 'Stock opname deleted');
        });
    }

    public function activities(Request $request)
    {
        $productId = $request->filled('product_id') ? (int) $request->input('product_id') : null;
        $from = $request->input('from');
        $to = $request->input('to');
        $user = $request->input('user');

        $adjustments = Adjustment::query()
            ->with('details')
            ->when($from, fn($qr)=>$qr->whereDate('adjustment_date','>=',$from))
            ->when($to, fn($qr)=>$qr->whereDate('adjustment_date','<=',$to))
            ->when($productId, fn($qr)=>$qr->whereHas('details', fn($d)=>$d->where('product_id',$productId)))
            ->when($user, function($qr) use ($user){
                if (Schema::hasColumn((new Adjustment)->getTable(), 'user_id')) { $qr->where('user_id', $user); }
                elseif (Schema::hasColumn((new Adjustment)->getTable(), 'created_by')) { $qr->where('created_by', $user); }
            })
            ->get()
            ->map(function ($a) {
                return [
                    'date' => $a->adjustment_date,
                    'type' => 'adjustment',
                    'number' => $a->adjustment_number,
                    'description' => $a->description,
                    'positive' => (float)$a->total >= 0,
                    'total' => (float)$a->total,
                    'id' => $a->id,
                ];
            });

        $opnames = StockOpname::query()
            ->with('details')
            ->when($from, fn($qr)=>$qr->whereDate('opname_date','>=',$from))
            ->when($to, fn($qr)=>$qr->whereDate('opname_date','<=',$to))
            ->when($productId, fn($qr)=>$qr->whereHas('details', fn($d)=>$d->where('product_id',$productId)))
            ->when($user, function($qr) use ($user){
                if (Schema::hasColumn((new StockOpname)->getTable(), 'user_id')) { $qr->where('user_id', $user); }
                elseif (Schema::hasColumn((new StockOpname)->getTable(), 'created_by')) { $qr->where('created_by', $user); }
            })
            ->get()
            ->map(function ($o) {
                $sumDiff = (float)$o->details->sum('difference');
                return [
                    'date' => $o->opname_date,
                    'type' => 'opname',
                    'number' => $o->opname_number,
                    'description' => $o->description,
                    'positive' => $sumDiff >= 0,
                    'total' => $sumDiff,
                    'id' => $o->id,
                ];
            });

        $items = $adjustments->concat($opnames)->sortByDesc('date')->values();

        $products = Product::orderBy('name')->get();
        $summaryIncrease = (float)$items->where('positive', true)->sum('total');
        $summaryDecrease = (float)abs($items->where('positive', false)->sum('total'));
        $netChange = $summaryIncrease - $summaryDecrease;

        return view('admin.stock-activities.index', [
            'items' => $items,
            'productId' => $productId,
            'from' => $from,
            'to' => $to,
            'user' => $user,
            'products' => $products,
            'summaryIncrease' => $summaryIncrease,
            'summaryDecrease' => $summaryDecrease,
            'netChange' => $netChange,
        ]);
    }
}
