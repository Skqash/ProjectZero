<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PurchaseOrder extends Model {
    protected $fillable = ['po_number','supplier_id','station_id','status','subtotal','vat_amount','total_amount','notes','ordered_by','received_by','ordered_at','received_at'];
    protected function casts(): array { return ['subtotal'=>'decimal:2','vat_amount'=>'decimal:2','total_amount'=>'decimal:2','ordered_at'=>'datetime','received_at'=>'datetime']; }
    public function supplier()   { return $this->belongsTo(Supplier::class); }
    public function station()    { return $this->belongsTo(Station::class); }
    public function orderedBy()  { return $this->belongsTo(User::class,'ordered_by'); }
    public function items()      { return $this->hasMany(PurchaseOrderItem::class,'po_id'); }
}
