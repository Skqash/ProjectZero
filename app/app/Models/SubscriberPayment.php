<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class SubscriberPayment extends Model {
    public $timestamps = false;
    protected $fillable = ['bill_id','subscriber_id','amount','payment_method','reference_number','collected_by','payment_date','notes'];
    protected function casts(): array { return ['amount'=>'decimal:2','payment_date'=>'date']; }
    public function subscriber() { return $this->belongsTo(InternetSubscriber::class,'subscriber_id'); }
    public function collector()  { return $this->belongsTo(User::class,'collected_by'); }
}
