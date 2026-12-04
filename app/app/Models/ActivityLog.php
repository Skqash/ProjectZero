<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model {
    public $timestamps = false;
    protected $fillable = ['user_id','action','model_type','model_id','description','old_values','new_values','ip_address','user_agent','station_id'];
    protected function casts(): array { return ['old_values'=>'array','new_values'=>'array','created_at'=>'datetime']; }
    public function user()    { return $this->belongsTo(User::class); }
    public function station() { return $this->belongsTo(Station::class); }
    public static function record(string $action, string $description, array $extra = []): void {
        static::create(array_merge(['action'=>$action,'description'=>$description,'user_id'=>auth()->id(),'station_id'=>auth()->user()?->station_id,'ip_address'=>request()->ip(),'user_agent'=>request()->userAgent()], $extra));
    }
}
