<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class InternetPlan extends Model {
    protected $fillable = ['name','speed_mbps','monthly_fee','description','is_active'];
    protected function casts(): array { return ['monthly_fee'=>'decimal:2','is_active'=>'boolean']; }
    public function subscribers() { return $this->hasMany(InternetSubscriber::class,'plan_id'); }
}
