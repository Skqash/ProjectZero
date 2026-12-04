<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 'unit_id', 'sku', 'name', 'description',
        'cost_price', 'selling_price', 'vat_type',
        'reorder_level', 'is_active', 'has_variants', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'cost_price'    => 'decimal:2',
            'selling_price' => 'decimal:2',
            'reorder_level' => 'decimal:2',
            'is_active'     => 'boolean',
            'has_variants'  => 'boolean',
        ];
    }

    public function category()   { return $this->belongsTo(Category::class); }
    public function unit()       { return $this->belongsTo(Unit::class); }
    public function creator()    { return $this->belongsTo(User::class, 'created_by'); }
    public function variants()   { return $this->hasMany(ProductVariant::class); }
    public function images()     { return $this->hasMany(ProductImage::class); }
    public function stockLevels(){ return $this->hasMany(StockLevel::class); }

    public function stockAt(int $stationId): float
    {
        return (float) $this->stockLevels()->where('station_id', $stationId)->value('quantity') ?? 0;
    }

    // VAT-exclusive: add 12% on top
    public function priceWithVat(): float
    {
        if ($this->vat_type === 'vat_exclusive') {
            return round($this->selling_price * 1.12, 2);
        }
        return (float) $this->selling_price;
    }

    public function vatAmount(): float
    {
        if ($this->vat_type === 'vat_exclusive') {
            return round($this->selling_price * 0.12, 2);
        }
        return 0;
    }
}
