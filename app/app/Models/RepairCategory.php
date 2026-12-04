<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class RepairCategory extends Model {
    public $timestamps = false;
    protected $fillable = ['name','description','is_active'];
    protected function casts(): array { return ['is_active'=>'boolean']; }
    public function jobs() { return $this->hasMany(RepairJob::class,'repair_category_id'); }
}
