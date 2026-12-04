<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = DB::table('customers')->orderBy('last_name')->paginate(25);
        return view('customers.index', compact('customers'));
    }
}
