<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'sku',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'compare_price',
        'cost_price',
        'stock_quantity',
        'min_stock_level',
        'track_stock',
        'is_active',
        'is_featured',
        'weight',
        'length',
        'width',
        'height',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'compare_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_stock_level' => 'integer',
        'track_stock' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'weight' => 'decimal:2',
        'length' => 'decimal:2',
        'width' => 'decimal:2',
        'height' => 'decimal:2',
    ];

    protected $appends = [
        'formatted_price',
        'formatted_compare_price',
        'discount_percentage',
        'is_in_stock',
        'primary_image',
    ];

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class)
            ->withTimestamps();
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasMany
    {
        return $this->images()->where('is_primary', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeInStock(Builder $query): Builder
    {
        return $query->where('stock_quantity', '>', 0);
    }

    public function scopeByCategory(Builder $query, $categoryId): Builder
    {
        return $query->whereHas('categories', function ($q) use ($categoryId) {
            $q->where('categories.id', $categoryId);
        });
    }

    public function scopeSearch(Builder $query, string $search): Builder
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('sku', 'like', "%{$search}%");
        });
    }

    public function scopePriceRange(Builder $query, $min, $max): Builder
    {
        return $query->whereBetween('price', [$min, $max]);
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'IDR ' . number_format($this->price, 0, ',', '.');
    }

    public function getFormattedComparePriceAttribute(): ?string
    {
        return $this->compare_price ? 'IDR ' . number_format($this->compare_price, 0, ',', '.') : null;
    }

    public function getDiscountPercentageAttribute(): ?float
    {
        if (!$this->compare_price) {
            return null;
        }

        return round((($this->compare_price - $this->price) / $this->compare_price) * 100, 2);
    }

    public function getIsInStockAttribute(): bool
    {
        return !$this->track_stock || $this->stock_quantity > 0;
    }

    public function getPrimaryImageAttribute(): ?ProductImage
    {
        return $this->primaryImage->first() ?? $this->images->first();
    }

    public function getPrimaryImageUrlAttribute(): string
    {
        $image = $this->primary_image;

        if (!$image) {
            return asset('images/default-product.jpg');
        }

        return asset('storage/products/' . $image->image_path);
    }

    public function isInLowStock(): bool
    {
        return $this->track_stock && $this->stock_quantity <= $this->min_stock_level;
    }

    public function hasStock(int $quantity): bool
    {
        return !$this->track_stock || $this->stock_quantity >= $quantity;
    }

    public function decreaseStock(int $quantity): bool
    {
        if (!$this->hasStock($quantity)) {
            return false;
        }

        if ($this->track_stock) {
            $this->stock_quantity -= $quantity;
            $this->save();
        }

        return true;
    }

    public function increaseStock(int $quantity): void
    {
        if ($this->track_stock) {
            $this->stock_quantity += $quantity;
            $this->save();
        }
    }

    public function getUrlAttribute(): string
    {
        return route('products.show', $this->slug);
    }
}