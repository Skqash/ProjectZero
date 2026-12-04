<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class SubscriberController extends Controller
{
    public function index()
    {
        $subscribers = DB::table('internet_subscribers')
            ->join('customers','customers.id','=','internet_subscribers.customer_id')
            ->join('internet_plans','internet_plans.id','=','internet_subscribers.plan_id')
            ->select('internet_subscribers.*','internet_plans.name as plan_name','internet_plans.monthly_fee',
                DB::raw("customers.first_name||' '||customers.last_name as customer_name"))
            ->orderBy('internet_subscribers.account_name')
            ->paginate(25);

        return view('subscribers.index', compact('subscribers'));
    }
}
