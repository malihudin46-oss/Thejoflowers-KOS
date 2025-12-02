<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProductImage extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'product_id',
        'image_path',
        'alt_text',
        'sort_order',
        'is_primary',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_primary' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/products/' . $this->image_path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        // You can implement thumbnail generation here
        return $this->url;
    }

    /**
     * Set as primary image for the product
     */
    public function setAsPrimary(): void
    {
        // Remove primary status from all other images
        $this->product->images()->where('id', '!=', $this->id)->update(['is_primary' => false]);

        // Set this image as primary
        $this->update(['is_primary' => true]);
    }
}