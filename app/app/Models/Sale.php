<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'sale_number', 'receipt_number', 'station_id', 'customer_id',
        'cashier_id', 'status', 'subtotal', 'discount_amount',
        'vat_amount', 'total_amount', 'amount_tendered', 'change_amount',
        'notes', 'voided_by', 'voided_at', 'void_reason',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'        => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'vat_amount'      => 'decimal:2',
            'total_amount'    => 'decimal:2',
            'amount_tendered' => 'decimal:2',
            'change_amount'   => 'decimal:2',
            'voided_at'       => 'datetime',
        ];
    }

    public function station()  { return $this->belongsTo(Station::class); }
    public function customer() { return $this->belongsTo(Customer::class); }
    public function cashier()  { return $this->belongsTo(User::class, 'cashier_id'); }
    public function voidedBy() { return $this->belongsTo(User::class, 'voided_by'); }
    public function items()    { return $this->hasMany(SaleItem::class); }
    public function payments() { return $this->hasMany(SalePayment::class); }
    public function refunds()  { return $this->hasMany(Refund::class); }

    public function isVoidable(): bool
    {
        return $this->status === 'completed';
    }
}
