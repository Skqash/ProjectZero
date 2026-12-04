<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairJobPayment extends Model {
    public $timestamps = false;
    protected $fillable = ['job_id','amount','payment_method','reference_number','collected_by','payment_date','notes'];
    protected function casts(): array { return ['amount'=>'decimal:2','payment_date'=>'date']; }
    public function job()       { return $this->belongsTo(RepairJob::class); }
    public function collector() { return $this->belongsTo(User::class,'collected_by'); }
}
