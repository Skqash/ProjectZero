<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index()
    {
        $loans = DB::table('loans')
            ->join('customers','customers.id','=','loans.customer_id')
            ->select('loans.*',DB::raw("customers.first_name||' '||customers.last_name as customer_name"))
            ->orderByDesc('loans.created_at')
            ->paginate(25);

        return view('loans.index', compact('loans'));
    }
}
