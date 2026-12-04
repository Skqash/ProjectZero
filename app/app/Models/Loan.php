<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Loan extends Model {
    protected $fillable = ['loan_number','customer_id','principal_amount','interest_rate','total_amount','balance','payment_schedule','installment_amount','status','notes','approved_by'];
    protected function casts(): array { return ['principal_amount'=>'decimal:2','interest_rate'=>'decimal:2','total_amount'=>'decimal:2','balance'=>'decimal:2','installment_amount'=>'decimal:2']; }
    public function customer()  { return $this->belongsTo(Customer::class); }
    public function approver()  { return $this->belongsTo(User::class,'approved_by'); }
    public function payments()  { return $this->hasMany(LoanPayment::class); }
    public function items()     { return $this->hasMany(LoanItem::class); }
}
