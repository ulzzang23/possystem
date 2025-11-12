<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\Cash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));
        $cashId = $request->filled('cash_id') ? (int) $request->input('cash_id') : null;
        $categoryId = $request->filled('transaction_category_id') ? (int) $request->input('transaction_category_id') : null;
        $type = $request->input('type'); // in|out
        $from = $request->input('from');
        $to = $request->input('to');

        $transactions = Transaction::with(['category','cash'])
            ->when($q, fn($qr) => $qr->where(function($w) use ($q){
                $w->where('name','like',"%{$q}%")
                  ->orWhere('description','like',"%{$q}%");
            }))
            ->when($cashId, fn($qr) => $qr->where('cash_id',$cashId))
            ->when($categoryId, fn($qr) => $qr->where('transaction_category_id',$categoryId))
            ->when($type, function($qr) use ($type){
                $qr->whereHas('category', function($q) use ($type){ $q->where('parent_type',$type); });
            })
            ->when($from, fn($qr) => $qr->whereDate('date','>=',$from))
            ->when($to, fn($qr) => $qr->whereDate('date','<=',$to))
            ->orderByDesc('date')
            ->paginate(15)
            ->withQueryString();

        $cashes = Cash::orderBy('name')->get();
        $categories = TransactionCategory::orderBy('name')->get();

        // summary
        $inflow = Transaction::whereHas('category', fn($q)=>$q->where('parent_type','in'))
                    ->when($from, fn($qr)=>$qr->whereDate('date','>=',$from))
                    ->when($to, fn($qr)=>$qr->whereDate('date','<=',$to))
                    ->sum('amount');
        $outflow = Transaction::whereHas('category', fn($q)=>$q->where('parent_type','out'))
                    ->when($from, fn($qr)=>$qr->whereDate('date','>=',$from))
                    ->when($to, fn($qr)=>$qr->whereDate('date','<=',$to))
                    ->sum('amount');
        $balance = Cash::sum('amount');

        return view('admin.transactions.index', compact('transactions','cashes','categories','q','cashId','categoryId','type','from','to','inflow','outflow','balance'));
    }

    public function create()
    {
        $cashes = Cash::orderBy('name')->get();
        $categories = TransactionCategory::orderBy('name')->get();
        return view('admin.transactions.create', compact('cashes','categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'transaction_category_id' => 'required|exists:transaction_categories,id',
            'cash_id' => 'required|exists:cashes,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'reference' => 'nullable|string|max:100',
        ]);

        return DB::transaction(function () use ($data) {
            $imagePath = $data['image'] ?? null;
            if (!empty($imagePath) && str_starts_with($imagePath, 'data:image/')) {
                if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $imagePath, $m)) {
                    $ext = strtolower($m[1]);
                    $bin = base64_decode($m[2]);
                    $filename = 'transactions/'.uniqid('', true).'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                    Storage::disk('public')->put($filename, $bin);
                    $imagePath = Storage::url($filename);
                }
            }

            $txn = Transaction::create([
                'date' => $data['date'],
                'transaction_category_id' => $data['transaction_category_id'],
                'cash_id' => $data['cash_id'],
                'name' => $data['name'],
                'amount' => $data['amount'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
            ]);

            // adjust cash balance based on category type
            $category = $txn->category()->first();
            $cash = Cash::lockForUpdate()->find($txn->cash_id);
            if ($category && $cash) {
                if (($category->parent_type ?? 'in') === 'out') {
                    $cash->amount = (float)$cash->amount - (float)$txn->amount;
                } else {
                    $cash->amount = (float)$cash->amount + (float)$txn->amount;
                }
                $cash->save();
            }

            return redirect()->route('admin.transactions.index')->with('success', 'Transaction created');
        });
    }

    public function edit(Transaction $transaction)
    {
        $cashes = Cash::orderBy('name')->get();
        $categories = TransactionCategory::orderBy('name')->get();
        return view('admin.transactions.edit', compact('transaction','cashes','categories'));
    }

    public function update(Request $request, Transaction $transaction)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'transaction_category_id' => 'required|exists:transaction_categories,id',
            'cash_id' => 'required|exists:cashes,id',
            'name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'reference' => 'nullable|string|max:100',
        ]);

        return DB::transaction(function () use ($data, $transaction) {
            // reverse previous effect
            $prevCategory = $transaction->category()->first();
            $prevCash = Cash::lockForUpdate()->find($transaction->cash_id);
            if ($prevCategory && $prevCash) {
                if (($prevCategory->parent_type ?? 'in') === 'out') {
                    $prevCash->amount = (float)$prevCash->amount + (float)$transaction->amount; // reverse outflow
                } else {
                    $prevCash->amount = (float)$prevCash->amount - (float)$transaction->amount; // reverse inflow
                }
                $prevCash->save();
            }

            $imagePath = $transaction->image;
            if (!empty($data['image'])) {
                $imagePath = $data['image'];
                if (str_starts_with($imagePath, 'data:image/')) {
                    if (preg_match('/^data:image\/(\w+);base64,(.*)$/', $imagePath, $m)) {
                        $ext = strtolower($m[1]);
                        $bin = base64_decode($m[2]);
                        $filename = 'transactions/'.uniqid('', true).'.'.($ext === 'jpeg' ? 'jpg' : $ext);
                        Storage::disk('public')->put($filename, $bin);
                        $imagePath = Storage::url($filename);
                    }
                }
            }

            $transaction->update([
                'date' => $data['date'],
                'transaction_category_id' => $data['transaction_category_id'],
                'cash_id' => $data['cash_id'],
                'name' => $data['name'],
                'amount' => $data['amount'],
                'description' => $data['description'] ?? null,
                'image' => $imagePath,
            ]);

            // apply new effect
            $newCategory = $transaction->category()->first();
            $newCash = Cash::lockForUpdate()->find($transaction->cash_id);
            if ($newCategory && $newCash) {
                if (($newCategory->parent_type ?? 'in') === 'out') {
                    $newCash->amount = (float)$newCash->amount - (float)$transaction->amount;
                } else {
                    $newCash->amount = (float)$newCash->amount + (float)$transaction->amount;
                }
                $newCash->save();
            }

            return redirect()->route('admin.transactions.index')->with('success', 'Transaction updated');
        });
    }

    public function destroy(Transaction $transaction)
    {
        return DB::transaction(function () use ($transaction) {
            $category = $transaction->category()->first();
            $cash = Cash::lockForUpdate()->find($transaction->cash_id);
            if ($category && $cash) {
                if (($category->parent_type ?? 'in') === 'out') {
                    $cash->amount = (float)$cash->amount + (float)$transaction->amount; // reverse
                } else {
                    $cash->amount = (float)$cash->amount - (float)$transaction->amount; // reverse
                }
                $cash->save();
            }
            $transaction->delete();
            return redirect()->route('admin.transactions.index')->with('success', 'Transaction deleted');
        });
    }
}
