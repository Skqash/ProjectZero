<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ProductVariant extends Model {
    protected $fillable = ['product_id','name','sku','cost_price','selling_price','is_active'];
    protected function casts(): array { return ['cost_price'=>'decimal:2','selling_price'=>'decimal:2','is_active'=>'boolean']; }
    public function product() { return $this->belongsTo(Product::class); }
    public function stockLevels() { return $this->hasMany(StockLevel::class,'variant_id'); }
}
