<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockAdjustment extends Model {
    protected $fillable = ['adjustment_number','station_id','reason','notes','status','requested_by','approved_by'];
    public function station()   { return $this->belongsTo(Station::class); }
    public function requester() { return $this->belongsTo(User::class,'requested_by'); }
    public function approver()  { return $this->belongsTo(User::class,'approved_by'); }
}
