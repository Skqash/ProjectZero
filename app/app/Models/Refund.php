<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Refund extends Model {
    protected $fillable = ['refund_number','sale_id','reason','subtotal','vat_amount','total_amount','refund_method','status','requested_by','approved_by'];
    protected function casts(): array { return ['subtotal'=>'decimal:2','vat_amount'=>'decimal:2','total_amount'=>'decimal:2']; }
    public function sale()        { return $this->belongsTo(Sale::class); }
    public function requester()   { return $this->belongsTo(User::class,'requested_by'); }
    public function approver()    { return $this->belongsTo(User::class,'approved_by'); }
    public function items()       { return $this->hasMany(RefundItem::class); }
}
