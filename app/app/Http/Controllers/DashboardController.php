<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'sales_today'      => DB::table('sales')
                ->where('status', 'completed')
                ->whereDate('created_at', today())
                ->count(),
            'revenue_today'    => DB::table('sales')
                ->where('status', 'completed')
                ->whereDate('created_at', today())
                ->sum('total_amount'),
            'low_stock'        => DB::table('stock_levels')
                ->join('products', 'stock_levels.product_id', '=', 'products.id')
                ->whereRaw('stock_levels.quantity <= products.reorder_level')
                ->where('products.reorder_level', '>', 0)
                ->count(),
            'pending_repairs'  => DB::table('repair_jobs')
                ->whereNotIn('status', ['released', 'cancelled'])
                ->count(),
            'active_loans'     => DB::table('loans')
                ->where('status', 'active')
                ->count(),
            'active_subscribers' => DB::table('internet_subscribers')
                ->where('status', 'active')
                ->count(),
        ];

        return view('dashboard', compact('stats', 'user'));
    }
}
