<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cash;
use Illuminate\Http\Request;

class CashController extends Controller
{
    public function index()
    {
        $cashes = Cash::orderBy('name')->paginate(15);
        $totalBalance = Cash::sum('amount');
        return view('admin.cash.index', compact('cashes', 'totalBalance'));
    }

    public function create()
    {
        return view('admin.cash.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'nullable|numeric',
        ]);
        Cash::create([
            'name' => $data['name'],
            'amount' => $data['amount'] ?? 0,
        ]);
        return redirect()->route('admin.cash.index')->with('success', 'Cash created');
    }

    public function edit(Cash $cash)
    {
        return view('admin.cash.edit', compact('cash'));
    }

    public function update(Request $request, Cash $cash)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'amount' => 'nullable|numeric',
        ]);
        $cash->update([
            'name' => $data['name'],
            'amount' => $data['amount'] ?? $cash->amount,
        ]);
        return redirect()->route('admin.cash.index')->with('success', 'Cash updated');
    }

    public function destroy(Cash $cash)
    {
        $cash->delete();
        return redirect()->route('admin.cash.index')->with('success', 'Cash deleted');
    }
}
