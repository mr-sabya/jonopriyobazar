<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\File;

class Product extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'slug',
        'type',
        'attribute_set_id',
        'quantity',
        'sale_price',
        'actual_price',
        'off',
        'is_percentage',
        'point',
        'image',
        'description',
        'is_stock',
        'added_by'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'sale_price' => 'double',
        'actual_price' => 'double',
        'quantity' => 'integer',
        'point' => 'integer',
        'is_stock' => 'boolean',
        'is_percentage' => 'boolean',
    ];

    /**
     * Relationship: Categories associated with this product.
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Relationship: Variations (only for variable products).
     */
    public function variants(): HasMany
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sale_price')->orderBy('id');
    }

    public function attributeSet()
    {
        return $this->belongsTo(AttributeSet::class);
    }

    public function isVariable(): bool
    {
        return $this->type === 'variable';
    }

    /**
     * Take units out of stock (simple products). Marks the product out of stock at 0.
     * Throws when there is not enough. Call inside a transaction.
     */
    public function reduceStock(int $qty): void
    {
        $row = static::whereKey($this->id)->lockForUpdate()->first();
        $have = (int) $row->quantity;
        if ($have < $qty) {
            throw new \Exception('Not enough stock for ' . $row->name . ' (only ' . $have . ' left).');
        }
        $row->quantity = (string) ($have - $qty);
        if ($have - $qty <= 0) {
            $row->is_stock = false;
        }
        $row->save();
    }

    /** Put units back (cancelled order). Back in stock once there is something to sell. */
    public function restoreStock(int $qty): void
    {
        $row = static::whereKey($this->id)->lockForUpdate()->first();
        $row->quantity = (string) ((int) $row->quantity + $qty);
        if ((int) $row->quantity > 0) {
            $row->is_stock = true;
        }
        $row->save();
    }

    /** A variable product mirrors its variations: total stock and "any variation in stock". */
    public function syncFromVariants(): void
    {
        $inStock = $this->variants()->where('is_stock', true)->where('quantity', '>', 0);
        $this->quantity = (string) $inStock->sum('quantity');
        $this->is_stock = $inStock->exists();
        $this->save();
    }

    /**
     * Relationship: Items in Wishlists.
     */
    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class, 'product_id');
    }

    /**
     * Relationship: Link to an active Flash Sale Item.
     */
    public function flashSaleItem(): HasOne
    {
        return $this->hasOne(FlashSaleItem::class, 'product_id');
    }

    /**
     * Relationship: Times this product has been ordered.
     */
    public function orderItems(): HasMany
    {
        return $this->hasMany(Orderitem::class, 'product_id');
    }

    /**
     * Accessor: Image URL with fallback to demo image.
     */
    public function getImageUrlAttribute()
    {
        // No disk check: the browser falls back to the demo image via onerror
        // (see image_fallback_url) so a wrong public_path() can't hide real images.
        if (!empty($this->image)) {
            return asset('upload/images/' . $this->image);
        }

        return $this->image_fallback_url;
    }

    /**
     * Accessor: Placeholder used when the product image is missing.
     */
    public function getImageFallbackUrlAttribute()
    {
        return asset('assets/frontend/images/demo-image.png');
    }

    /**
     * Accessor: Sanitized description for clean UI display.
     */
    public function getCleanDescriptionAttribute()
    {
        $content = $this->description;
        // Replace multiple <br> with one
        $content = preg_replace('/(<br\s*\/?>\s*){2,}/i', '<br>', $content);
        // Remove empty paragraphs
        $content = preg_replace('/<p>\s*(<br\s*\/?>|&nbsp;)*\s*<\/p>/i', '', $content);

        return trim($content);
    }

    /**
     * Scope: Only products that are marked as in stock.
     */
    public function scopeInStock($query)
    {
        return $query->where('is_stock', true)->where('quantity', '>', 0);
    }

    /**
     * Scope: Products added by a specific admin/user.
     */
    public function scopeByAddedBy($query, $userId)
    {
        return $query->where('added_by', $userId);
    }
}
