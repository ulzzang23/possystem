<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\ProfitLoss;
use App\Models\LogHistory;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->input('tab', 'sales');
        $from = $request->input('from', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $to = $request->input('to', Carbon::now()->endOfMonth()->format('Y-m-d'));

        return view('admin.reports.index', compact('tab', 'from', 'to'));
    }

    public function sales(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $customerId = $request->filled('customer_id') ? (int)$request->input('customer_id') : null;

        $ordersQ = Order::with('customer')
            ->when($from, fn($q)=>$q->whereDate('order_date', '>=', $from))
            ->when($to, fn($q)=>$q->whereDate('order_date', '<=', $to))
            ->when($customerId, fn($q)=>$q->where('customer_id', $customerId));

        $totalSales = (float) $ordersQ->clone()->sum('total_cost');
        $orderCount = (int) $ordersQ->clone()->count();

        $bestProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as qty'), DB::raw('SUM(total_price) as revenue'))
            ->when($from, fn($q)=>$q->whereHas('order', fn($o)=>$o->whereDate('order_date', '>=', $from)))
            ->when($to, fn($q)=>$q->whereHas('order', fn($o)=>$o->whereDate('order_date', '<=', $to)))
            ->when($customerId, fn($q)=>$q->whereHas('order', fn($o)=>$o->where('customer_id', $customerId)))
            ->groupBy('product_id')
            ->orderByDesc('qty')
            ->with('product')
            ->limit(10)
            ->get();

        $customers = Customer::orderBy('name')->get();

        $dailySales = Order::select(DB::raw('DATE(order_date) as d'), DB::raw('SUM(total_cost) as total'))
            ->when($from, fn($q)=>$q->whereDate('order_date', '>=', $from))
            ->when($to, fn($q)=>$q->whereDate('order_date', '<=', $to))
            ->groupBy(DB::raw('DATE(order_date)'))
            ->orderBy('d')
            ->get();

        return view('admin.reports.sales', compact('from','to','customerId','totalSales','orderCount','bestProducts','customers','dailySales'));
    }

    public function purchases(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $supplierId = $request->filled('supplier_id') ? (int)$request->input('supplier_id') : null;

        $purchasesQ = Purchase::with('supplier')
            ->when($from, fn($q)=>$q->whereDate('purchase_date', '>=', $from))
            ->when($to, fn($q)=>$q->whereDate('purchase_date', '<=', $to))
            ->when($supplierId, fn($q)=>$q->where('supplier_id', $supplierId));

        $totalPurchases = (float) $purchasesQ->clone()->sum('total_cost');
        $purchaseCount = (int) $purchasesQ->clone()->count();

        $topSuppliers = Purchase::select('supplier_id', DB::raw('COUNT(*) as cnt'), DB::raw('SUM(total_cost) as spend'))
            ->when($from, fn($q)=>$q->whereDate('purchase_date', '>=', $from))
            ->when($to, fn($q)=>$q->whereDate('purchase_date', '<=', $to))
            ->groupBy('supplier_id')
            ->orderByDesc('spend')
            ->with('supplier')
            ->limit(10)
            ->get();

        $suppliers = Supplier::orderBy('name')->get();

        $dailyPurchases = Purchase::select(DB::raw('DATE(purchase_date) as d'), DB::raw('SUM(total_cost) as total'))
            ->when($from, fn($q)=>$q->whereDate('purchase_date', '>=', $from))
            ->when($to, fn($q)=>$q->whereDate('purchase_date', '<=', $to))
            ->groupBy(DB::raw('DATE(purchase_date)'))
            ->orderBy('d')
            ->get();

        return view('admin.reports.purchases', compact('from','to','supplierId','totalPurchases','purchaseCount','topSuppliers','suppliers','dailyPurchases'));
    }

    public function profitLoss(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $revenue = (float) Order::when($from, fn($q)=>$q->whereDate('order_date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('order_date','<=',$to))
            ->sum('total_cost');

        $cost = (float) Purchase::when($from, fn($q)=>$q->whereDate('purchase_date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('purchase_date','<=',$to))
            ->sum('total_cost');

        $grossProfit = $revenue - $cost;

        $plIn = (float) ProfitLoss::when($from, fn($q)=>$q->whereDate('date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('date','<=',$to))
            ->where('amount','>',0)
            ->sum('amount');
        $plOut = (float) ProfitLoss::when($from, fn($q)=>$q->whereDate('date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('date','<=',$to))
            ->where('amount','<',0)
            ->sum('amount');

        $netIncome = $grossProfit + $plIn + $plOut; // plOut negative

        $monthly = Order::select(DB::raw('DATE_FORMAT(order_date, "%Y-%m") as ym'), DB::raw('SUM(total_cost) as revenue'))
            ->when($from, fn($q)=>$q->whereDate('order_date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('order_date','<=',$to))
            ->groupBy('ym')->orderBy('ym')->get();
        $monthlyCost = Purchase::select(DB::raw('DATE_FORMAT(purchase_date, "%Y-%m") as ym'), DB::raw('SUM(total_cost) as cost'))
            ->when($from, fn($q)=>$q->whereDate('purchase_date','>=',$from))
            ->when($to, fn($q)=>$q->whereDate('purchase_date','<=',$to))
            ->groupBy('ym')->orderBy('ym')->get();

        return view('admin.reports.profit-loss', compact('from','to','revenue','cost','grossProfit','plIn','plOut','netIncome','monthly','monthlyCost'));
    }

    public function logs(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');
        $table = $request->input('table');
        $action = $request->input('action');
        $q = trim((string) $request->input('q'));

        $logs = LogHistory::when($from, fn($qr)=>$qr->whereDate('timestamp','>=',$from))
            ->when($to, fn($qr)=>$qr->whereDate('timestamp','<=',$to))
            ->when($table, fn($qr)=>$qr->where('table_name', $table))
            ->when($action, fn($qr)=>$qr->where('action', $action))
            ->when($q, fn($qr)=>$qr->where(fn($w)=>$w->where('user','like',"%{$q}%")->orWhere('entity_id','like',"%{$q}%")))
            ->orderByDesc('timestamp')
            ->paginate(20)
            ->withQueryString();

        $tables = LogHistory::select('table_name')->distinct()->pluck('table_name');
        $actions = LogHistory::select('action')->distinct()->pluck('action');

        return view('admin.reports.logs', compact('logs','from','to','table','action','q','tables','actions'));
    }

    public function export(Request $request, string $type)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        switch ($type) {
            case 'sales-csv':
                $rows = Order::select('order_number','order_date','total_cost')
                    ->when($from, fn($q)=>$q->whereDate('order_date','>=',$from))
                    ->when($to, fn($q)=>$q->whereDate('order_date','<=',$to))
                    ->orderBy('order_date')->get();
                return $this->csvDownload($rows, 'sales.csv', ['order_number','order_date','total_cost']);
            case 'purchases-csv':
                $rows = Purchase::select('purchase_number','purchase_date','total_cost')
                    ->when($from, fn($q)=>$q->whereDate('purchase_date','>=',$from))
                    ->when($to, fn($q)=>$q->whereDate('purchase_date','<=',$to))
                    ->orderBy('purchase_date')->get();
                return $this->csvDownload($rows, 'purchases.csv', ['purchase_number','purchase_date','total_cost']);
            case 'profit-loss-csv':
                $revenue = (float) Order::when($from, fn($q)=>$q->whereDate('order_date','>=',$from))
                    ->when($to, fn($q)=>$q->whereDate('order_date','<=',$to))
                    ->sum('total_cost');
                $cost = (float) Purchase::when($from, fn($q)=>$q->whereDate('purchase_date','>=',$from))
                    ->when($to, fn($q)=>$q->whereDate('purchase_date','<=',$to))
                    ->sum('total_cost');
                $grossProfit = $revenue - $cost;
                $plIn = (float) ProfitLoss::when($from, fn($q)=>$q->whereDate('date','>=',$from))
                    ->when($to, fn($q)=>$q->whereDate('date','<=',$to))
                    ->where('amount','>',0)->sum('amount');
                $plOut = (float) ProfitLoss::when($from, fn($q)=>$q->whereDate('date','>=',$from))
                    ->when($to, fn($q)=>$q->whereDate('date','<=',$to))
                    ->where('amount','<',0)->sum('amount');
                $netIncome = $grossProfit + $plIn + $plOut;
                $rows = collect([
                    ['metric' => 'Revenue', 'amount' => $revenue],
                    ['metric' => 'Cost', 'amount' => $cost],
                    ['metric' => 'Gross Profit', 'amount' => $grossProfit],
                    ['metric' => 'Other In (+)', 'amount' => $plIn],
                    ['metric' => 'Other Out (-)', 'amount' => $plOut],
                    ['metric' => 'Net Income', 'amount' => $netIncome],
                ]);
                return $this->csvDownload($rows, 'profit-loss.csv', ['metric','amount']);
            case 'logs-csv':
                $rows = LogHistory::select('timestamp','table_name','entity_id','action','user')
                    ->when($from, fn($q)=>$q->whereDate('timestamp','>=',$from))
                    ->when($to, fn($q)=>$q->whereDate('timestamp','<=',$to))
                    ->orderByDesc('timestamp')->get();
                return $this->csvDownload($rows, 'logs.csv', ['timestamp','table_name','entity_id','action','user']);
            default:
                abort(404);
        }
    }

    protected function csvDownload($rows, string $filename, array $columns)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];
        $callback = function() use ($rows, $columns) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $columns);
            foreach ($rows as $r) {
                $line = [];
                foreach ($columns as $c) { $line[] = data_get($r, $c); }
                fputcsv($out, $line);
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}
