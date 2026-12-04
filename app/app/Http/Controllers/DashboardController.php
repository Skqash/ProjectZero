<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Admin and Manager go straight to analytics
        if ($user->isManager()) {
            return redirect()->route('analytics');
        }

        // Cashier dashboard
        $today = now()->startOfDay();
        $stats = [
            'sales_today'   => DB::table('sales')->where('status','completed')->whereDate('created_at',today())->where('cashier_id',$user->id)->count(),
            'revenue_today' => DB::table('sales')->where('status','completed')->whereDate('created_at',today())->where('cashier_id',$user->id)->sum('total_amount'),
            'pending_repairs' => DB::table('repair_jobs')->whereNotIn('status',['released','cancelled'])->count(),
            'low_stock'     => DB::table('stock_levels')->join('products','stock_levels.product_id','=','products.id')->whereRaw('stock_levels.quantity <= products.reorder_level')->where('products.reorder_level','>',0)->count(),
        ];

        return view('dashboard', compact('stats','user'));
    }
}
