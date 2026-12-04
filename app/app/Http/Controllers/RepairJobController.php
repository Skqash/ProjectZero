<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class RepairJobController extends Controller
{
    public function index()
    {
        $jobs = DB::table('repair_jobs')
            ->join('repair_categories','repair_categories.id','=','repair_jobs.repair_category_id')
            ->leftJoin('customers','customers.id','=','repair_jobs.customer_id')
            ->leftJoin('users','users.id','=','repair_jobs.assigned_to')
            ->select('repair_jobs.*','repair_categories.name as category_name','users.name as technician',
                DB::raw("COALESCE(customers.first_name||' '||customers.last_name, repair_jobs.customer_name) as cust_name"))
            ->orderByDesc('repair_jobs.created_at')
            ->paginate(25);

        return view('repairs.index', compact('jobs'));
    }
}
