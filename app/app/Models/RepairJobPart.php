<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairJobPart extends Model {
    public $timestamps = false;
    protected $fillable = ['job_id','product_id','description','quantity','unit_cost','unit_price','total_price'];
    public function job()     { return $this->belongsTo(RepairJob::class); }
    public function product() { return $this->belongsTo(Product::class); }
}
