<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PurchaseOrderItem extends Model {
    public $timestamps = false;
    protected $fillable = ['po_id','product_id','variant_id','quantity_ordered','quantity_received','cost_price','subtotal'];
    public function purchaseOrder() { return $this->belongsTo(PurchaseOrder::class,'po_id'); }
    public function product()       { return $this->belongsTo(Product::class); }
}
