<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class StockMovement extends Model {
    public $timestamps = false;
    protected $fillable = ['reference_type','reference_id','product_id','variant_id','from_station_id','to_station_id','quantity','quantity_before','quantity_after','notes','created_by'];
    protected function casts(): array { return ['quantity'=>'decimal:2','quantity_before'=>'decimal:2','quantity_after'=>'decimal:2','created_at'=>'datetime']; }
    public function product()     { return $this->belongsTo(Product::class); }
    public function fromStation() { return $this->belongsTo(Station::class,'from_station_id'); }
    public function toStation()   { return $this->belongsTo(Station::class,'to_station_id'); }
    public function creator()     { return $this->belongsTo(User::class,'created_by'); }
}
