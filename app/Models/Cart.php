<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cart extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'customer_id',
        'session_id',
        'subtotal',
        'tax_amount',
        'shipping_amount',
        'discount_amount',
        'total_amount',
        'currency',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'shipping_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function addItem(Product $product, int $quantity = 1, array $attributes = []): CartItem
    {
        $existingItem = $this->items()
            ->where('product_id', $product->id)
            ->where('product_attributes', json_encode($attributes))
            ->first();

        if ($existingItem) {
            $newQuantity = $existingItem->quantity + $quantity;

            if (!$product->hasStock($newQuantity)) {
                throw new \Exception("Insufficient stock for product: {$product->name}");
            }

            $existingItem->update([
                'quantity' => $newQuantity,
                'total_price' => $newQuantity * $existingItem->unit_price,
            ]);

            return $existingItem;
        }

        if (!$product->hasStock($quantity)) {
            throw new \Exception("Insufficient stock for product: {$product->name}");
        }

        return $this->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $product->price,
            'total_price' => $quantity * $product->price,
            'product_attributes' => $attributes,
        ]);
    }

    public function removeItem(CartItem $item): void
    {
        $item->delete();
        $this->refreshTotals();
    }

    public function updateItemQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeItem($item);
            return;
        }

        if (!$item->product->hasStock($quantity)) {
            throw new \Exception("Insufficient stock for product: {$item->product->name}");
        }

        $item->update([
            'quantity' => $quantity,
            'total_price' => $quantity * $item->unit_price,
        ]);

        $this->refreshTotals();
    }

    public function refreshTotals(): void
    {
        $subtotal = $this->items()->sum('total_price');
        $taxAmount = $subtotal * 0.11; // 11% tax

        $this->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total_amount' => $subtotal + $taxAmount + $this->shipping_amount - $this->discount_amount,
        ]);
    }

    public function clear(): void
    {
        $this->items()->delete();
        $this->update([
            'subtotal' => 0,
            'tax_amount' => 0,
            'shipping_amount' => 0,
            'discount_amount' => 0,
            'total_amount' => 0,
        ]);
    }

    public function isEmpty(): bool
    {
        return $this->items()->count() === 0;
    }

    public function getTotalItemsAttribute(): int
    {
        return $this->items()->sum('quantity');
    }

    public function getFormattedTotalAmountAttribute(): string
    {
        return 'IDR ' . number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedSubtotalAttribute(): string
    {
        return 'IDR ' . number_format($this->subtotal, 0, ',', '.');
    }
}