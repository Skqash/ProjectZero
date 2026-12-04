<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RefundItem extends Model {
    public $timestamps = false;
    protected $fillable = ['refund_id','sale_item_id','quantity','unit_price','total_amount'];
    public function refund()   { return $this->belongsTo(Refund::class); }
    public function saleItem() { return $this->belongsTo(SaleItem::class); }
}
