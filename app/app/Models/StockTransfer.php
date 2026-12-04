<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockTransfer extends Model {
    protected $fillable = ['transfer_number','from_station_id','to_station_id','status','notes','requested_by','approved_by','received_by','requested_at','approved_at','received_at'];
    protected function casts(): array { return ['requested_at'=>'datetime','approved_at'=>'datetime','received_at'=>'datetime']; }
    public function fromStation() { return $this->belongsTo(Station::class,'from_station_id'); }
    public function toStation()   { return $this->belongsTo(Station::class,'to_station_id'); }
    public function requester()   { return $this->belongsTo(User::class,'requested_by'); }
    public function items()       { return $this->hasMany(StockTransferItem::class,'transfer_id'); }
}
