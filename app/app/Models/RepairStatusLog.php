<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairStatusLog extends Model {
    public $timestamps = false;
    protected $fillable = ['job_id','from_status','to_status','notes','changed_by'];
    protected function casts(): array { return ['created_at'=>'datetime']; }
    public function job()       { return $this->belongsTo(RepairJob::class); }
    public function changedBy() { return $this->belongsTo(User::class,'changed_by'); }
}
