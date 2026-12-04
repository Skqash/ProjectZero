<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InternetSubscriber extends Model {
    protected $fillable = ['subscriber_number','customer_id','plan_id','account_name','address','status','connection_date','billing_day','balance','notes','created_by'];
    protected function casts(): array { return ['balance'=>'decimal:2','connection_date'=>'date']; }
    public function customer()  { return $this->belongsTo(Customer::class); }
    public function plan()      { return $this->belongsTo(InternetPlan::class,'plan_id'); }
    public function bills()     { return $this->hasMany(SubscriberBill::class,'subscriber_id'); }
    public function payments()  { return $this->hasMany(SubscriberPayment::class,'subscriber_id'); }
    public function creator()   { return $this->belongsTo(User::class,'created_by'); }
}
