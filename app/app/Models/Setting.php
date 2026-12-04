<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
class Setting extends Model {
    public $timestamps = false;
    protected $fillable = ['key','value','type','description','updated_by'];
    public static function get(string $key, mixed $default = null): mixed {
        return Cache::remember("setting_{$key}", 3600, fn() => static::where('key',$key)->value('value') ?? $default);
    }
    public static function set(string $key, mixed $value): void {
        static::updateOrCreate(['key'=>$key],['value'=>$value,'updated_by'=>auth()->id(),'updated_at'=>now()]);
        Cache::forget("setting_{$key}");
    }
}
