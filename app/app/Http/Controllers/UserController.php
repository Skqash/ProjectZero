<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $users = DB::table('users')
            ->join('roles','roles.id','=','users.role_id')
            ->leftJoin('stations','stations.id','=','users.station_id')
            ->select('users.id','users.name','users.username','users.is_active','users.last_login_at','roles.name as role_name','stations.name as station_name')
            ->whereNull('users.deleted_at')
            ->orderBy('users.name')
            ->paginate(25);

        return view('users.index', compact('users'));
    }
}
