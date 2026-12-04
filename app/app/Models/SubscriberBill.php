<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SubscriberBill extends Model {
    protected $fillable = ['bill_number','subscriber_id','billing_period_start','billing_period_end','amount_due','penalty_amount','total_amount','status','due_date'];
    protected function casts(): array { return ['amount_due'=>'decimal:2','penalty_amount'=>'decimal:2','total_amount'=>'decimal:2','billing_period_start'=>'date','billing_period_end'=>'date','due_date'=>'date']; }
    public function subscriber() { return $this->belongsTo(InternetSubscriber::class,'subscriber_id'); }
    public function payments()   { return $this->hasMany(SubscriberPayment::class,'bill_id'); }
}
