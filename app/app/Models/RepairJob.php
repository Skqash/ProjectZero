<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairJob extends Model {
    protected $fillable = ['job_number','repair_category_id','customer_id','customer_name','customer_phone','device_type','device_brand','device_model','serial_number','problem_description','diagnosis','estimated_cost','final_cost','status','priority','received_by','assigned_to','received_at','estimated_completion','completed_at','released_at','released_by','warranty_days','notes'];
    protected function casts(): array { return ['estimated_cost'=>'decimal:2','final_cost'=>'decimal:2','received_at'=>'datetime','estimated_completion'=>'date','completed_at'=>'datetime','released_at'=>'datetime']; }
    public function category()   { return $this->belongsTo(RepairCategory::class,'repair_category_id'); }
    public function customer()   { return $this->belongsTo(Customer::class); }
    public function receivedBy() { return $this->belongsTo(User::class,'received_by'); }
    public function assignedTo() { return $this->belongsTo(User::class,'assigned_to'); }
    public function parts()      { return $this->hasMany(RepairJobPart::class,'job_id'); }
    public function payments()   { return $this->hasMany(RepairJobPayment::class,'job_id'); }
    public function statusLogs() { return $this->hasMany(RepairStatusLog::class,'job_id'); }
    public function getAmountPaidAttribute(): float { return (float)$this->payments()->sum('amount'); }
    public function getBalanceDueAttribute(): float { return max(0, (float)$this->final_cost - $this->amount_paid); }
}
