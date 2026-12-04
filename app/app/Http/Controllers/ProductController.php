<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Category;
use App\Models\Unit;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->join('categories','categories.id','=','products.category_id')
            ->join('units','units.id','=','products.unit_id')
            ->select('products.*','categories.name as category_name','units.abbreviation as unit_abbr')
            ->whereNull('products.deleted_at')
            ->orderBy('products.name')
            ->paginate(25);

        return view('products.index', compact('products'));
    }
}
