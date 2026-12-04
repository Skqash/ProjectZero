<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LoanItem extends Model {
    public $timestamps = false;
    protected $fillable = ['loan_id','product_id','variant_id','description','quantity','unit_price','total_price'];
    public function loan()    { return $this->belongsTo(Loan::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
