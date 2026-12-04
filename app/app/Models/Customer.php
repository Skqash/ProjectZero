<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Customer extends Model {
    protected $fillable = ['customer_number','first_name','last_name','phone','email','address','store_credit','notes','is_active','created_by'];
    protected function casts(): array { return ['store_credit'=>'decimal:2','is_active'=>'boolean']; }
    public function getFullNameAttribute(): string { return "{$this->first_name} {$this->last_name}"; }
    public function sales()       { return $this->hasMany(Sale::class); }
    public function loans()       { return $this->hasMany(Loan::class); }
    public function subscribers() { return $this->hasMany(InternetSubscriber::class); }
    public function repairs()     { return $this->hasMany(RepairJob::class); }
    public function creator()     { return $this->belongsTo(User::class,'created_by'); }
}
