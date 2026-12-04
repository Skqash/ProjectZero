<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LoanPayment extends Model {
    public $timestamps = false;
    protected $fillable = ['loan_id','payment_number','amount','payment_method','reference_number','balance_before','balance_after','collected_by','payment_date'];
    protected function casts(): array { return ['amount'=>'decimal:2','balance_before'=>'decimal:2','balance_after'=>'decimal:2','payment_date'=>'date']; }
    public function loan()      { return $this->belongsTo(Loan::class); }
    public function collector() { return $this->belongsTo(User::class,'collected_by'); }
}
