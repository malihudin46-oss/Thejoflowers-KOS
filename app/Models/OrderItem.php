<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OrderItem extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'product_sku',
        'product_description',
        'quantity',
        'unit_price',
        'total_price',
        'tax_amount',
        'discount_amount',
        'product_attributes',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'product_attributes' => 'array',
    ];

    protected $appends = [
        'formatted_unit_price',
        'formatted_total_price',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return 'IDR ' . number_format($this->unit_price, 0, ',', '.');
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return 'IDR ' . number_format($this->total_price, 0, ',', '.');
    }

    public function getSubtotalAttribute(): float
    {
        return $this->total_price - $this->tax_amount - $this->discount_amount;
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'IDR ' . number_format($this->subtotal, 0, ',', '.');
    }
}