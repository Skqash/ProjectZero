<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Discount extends Model {
    protected $fillable = ['name','type','value','requires_approval','is_active'];
    protected function casts(): array { return ['value'=>'decimal:2','requires_approval'=>'boolean','is_active'=>'boolean']; }
}
