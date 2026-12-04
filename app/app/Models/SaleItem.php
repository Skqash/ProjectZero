<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SaleItem extends Model {
    public $timestamps = false;
    protected $fillable = ['sale_id','product_id','variant_id','quantity','unit_price','discount_amount','vat_amount','subtotal','total_amount'];
    protected function casts(): array { return ['quantity'=>'decimal:2','unit_price'=>'decimal:2','discount_amount'=>'decimal:2','vat_amount'=>'decimal:2','subtotal'=>'decimal:2','total_amount'=>'decimal:2']; }
    public function sale()    { return $this->belongsTo(Sale::class); }
    public function product() { return $this->belongsTo(Product::class); }
    public function variant() { return $this->belongsTo(ProductVariant::class); }
}
