<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        $today     = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // ── Revenue ────────────────────────────────────────────────────────
        $revenueToday = DB::table('sales')->where('status','completed')->whereDate('created_at',$today)->sum('total_amount');
        $revenueMonth = DB::table('sales')->where('status','completed')->whereBetween('created_at',[$thisMonth,now()])->sum('total_amount');
        $revenueLastMonth = DB::table('sales')->where('status','completed')->whereBetween('created_at',[$lastMonth,$lastMonthEnd])->sum('total_amount');
        $revenueGrowth = $revenueLastMonth > 0 ? round((($revenueMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1) : 0;

        // ── Sales counts ──────────────────────────────────────────────────
        $salesToday = DB::table('sales')->where('status','completed')->whereDate('created_at',$today)->count();
        $salesMonth = DB::table('sales')->where('status','completed')->whereBetween('created_at',[$thisMonth,now()])->count();

        // ── Daily revenue chart — last 30 days ────────────────────────────
        $dailyRevenue = DB::table('sales')
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
            ->where('status','completed')
            ->where('created_at','>=',now()->subDays(29)->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $chartDays = collect();
        for ($i = 29; $i >= 0; $i--) {
            $d = now()->subDays($i)->format('Y-m-d');
            $chartDays->push([
                'date'    => now()->subDays($i)->format('M d'),
                'total'   => (float)($dailyRevenue[$d]->total ?? 0),
                'count'   => (int)($dailyRevenue[$d]->count ?? 0),
            ]);
        }

        // ── Payment method breakdown ──────────────────────────────────────
        $paymentBreakdown = DB::table('sale_payments')
            ->join('sales','sales.id','=','sale_payments.sale_id')
            ->select('payment_method', DB::raw('SUM(sale_payments.amount) as total'), DB::raw('COUNT(*) as count'))
            ->where('sales.status','completed')
            ->whereBetween('sales.created_at',[$thisMonth,now()])
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        // ── Top selling products this month ───────────────────────────────
        $topProducts = DB::table('sale_items')
            ->join('sales','sales.id','=','sale_items.sale_id')
            ->join('products','products.id','=','sale_items.product_id')
            ->select('products.name', DB::raw('SUM(sale_items.quantity) as qty_sold'), DB::raw('SUM(sale_items.total_amount) as revenue'))
            ->where('sales.status','completed')
            ->whereBetween('sales.created_at',[$thisMonth,now()])
            ->groupBy('products.id','products.name')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        // ── Top categories ────────────────────────────────────────────────
        $topCategories = DB::table('sale_items')
            ->join('sales','sales.id','=','sale_items.sale_id')
            ->join('products','products.id','=','sale_items.product_id')
            ->join('categories','categories.id','=','products.category_id')
            ->select('categories.name', DB::raw('SUM(sale_items.total_amount) as revenue'))
            ->where('sales.status','completed')
            ->whereBetween('sales.created_at',[$thisMonth,now()])
            ->groupBy('categories.id','categories.name')
            ->orderByDesc('revenue')
            ->limit(6)
            ->get();

        // ── Inventory alerts ─────────────────────────────────────────────
        $lowStock = DB::table('stock_levels')
            ->join('products','products.id','=','stock_levels.product_id')
            ->join('stations','stations.id','=','stock_levels.station_id')
            ->select('products.name','products.reorder_level','stock_levels.quantity','stations.name as station')
            ->whereRaw('stock_levels.quantity <= products.reorder_level')
            ->where('products.reorder_level','>',0)
            ->where('products.is_active',true)
            ->orderBy('stock_levels.quantity')
            ->limit(10)
            ->get();

        // ── Repair stats ──────────────────────────────────────────────────
        $repairStats = DB::table('repair_jobs')
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        // ── Loans ─────────────────────────────────────────────────────────
        $loanStats = [
            'active'      => DB::table('loans')->where('status','active')->count(),
            'total_balance' => DB::table('loans')->where('status','active')->sum('balance'),
            'collected_month' => DB::table('loan_payments')->whereBetween('payment_date',[$thisMonth->format('Y-m-d'), now()->format('Y-m-d')])->sum('amount'),
        ];

        // ── Subscribers ───────────────────────────────────────────────────
        $subscriberStats = [
            'active'      => DB::table('internet_subscribers')->where('status','active')->count(),
            'suspended'   => DB::table('internet_subscribers')->where('status','suspended')->count(),
            'unpaid_bills'=> DB::table('subscriber_bills')->where('status','unpaid')->count(),
            'collected_month' => DB::table('subscriber_payments')->whereBetween('payment_date',[$thisMonth->format('Y-m-d'), now()->format('Y-m-d')])->sum('amount'),
        ];

        // ── Hourly sales today ────────────────────────────────────────────
        $hourlySales = DB::table('sales')
            ->select(DB::raw('strftime("%H", created_at) as hour'), DB::raw('SUM(total_amount) as total'), DB::raw('COUNT(*) as count'))
            ->where('status','completed')
            ->whereDate('created_at',$today)
            ->groupBy(DB::raw('strftime("%H", created_at)'))
            ->orderBy('hour')
            ->get()
            ->keyBy('hour');

        $hourlyChart = collect();
        for ($h = 6; $h <= 21; $h++) {
            $key = str_pad($h, 2, '0', STR_PAD_LEFT);
            $hourlyChart->push(['hour'=> $h.':00','total'=>(float)($hourlySales[$key]->total ?? 0),'count'=>(int)($hourlySales[$key]->count ?? 0)]);
        }

        // ── Recent sales ──────────────────────────────────────────────────
        $recentSales = DB::table('sales')
            ->join('users','users.id','=','sales.cashier_id')
            ->leftJoin('customers','customers.id','=','sales.customer_id')
            ->select('sales.receipt_number','sales.total_amount','sales.status','sales.created_at',
                     'users.name as cashier',
                     DB::raw("COALESCE(customers.first_name || ' ' || customers.last_name, 'Walk-in') as customer"))
            ->where('sales.status','completed')
            ->orderByDesc('sales.created_at')
            ->limit(10)
            ->get();

        // ── Voids this month ──────────────────────────────────────────────
        $voidsMonth = DB::table('sales')->where('status','voided')->whereBetween('created_at',[$thisMonth,now()])->count();

        return view('analytics.index', compact(
            'revenueToday','revenueMonth','revenueLastMonth','revenueGrowth',
            'salesToday','salesMonth','voidsMonth',
            'chartDays','hourlyChart',
            'paymentBreakdown','topProducts','topCategories',
            'lowStock','repairStats','loanStats','subscriberStats',
            'recentSales'
        ));
    }
}
