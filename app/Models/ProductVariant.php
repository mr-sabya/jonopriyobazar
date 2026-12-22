<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'sku', 'sale_price', 'actual_price', 'quantity', 'is_stock', 'point', 'image',
    ];

    protected $casts = [
        'sale_price' => 'integer',
        'actual_price' => 'integer',
        'quantity' => 'integer',
        'point' => 'integer',
        'is_stock' => 'boolean',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function values()
    {
        return $this->belongsToMany(AttributeValue::class, 'product_variant_values', 'product_variant_id', 'attribute_value_id')
            ->with('attribute')
            ->orderBy('attribute_values.attribute_id')
            ->orderBy('attribute_values.id');
    }

    public function reduceStock(int $qty): void
    {
        $row = static::whereKey($this->id)->lockForUpdate()->first();
        if ((int) $row->quantity < $qty) {
            throw new \Exception('Not enough stock for ' . $row->product->name . ' (' . $row->label . '), only ' . $row->quantity . ' left.');
        }
        $row->quantity -= $qty;
        if ($row->quantity <= 0) {
            $row->is_stock = false;
        }
        $row->save();
        $row->product->syncFromVariants();
    }

    public function restoreStock(int $qty): void
    {
        $row = static::whereKey($this->id)->lockForUpdate()->first();
        $row->quantity += $qty;
        if ($row->quantity > 0) {
            $row->is_stock = true;
        }
        $row->save();
        $row->product->syncFromVariants();
    }

    /** "1 Liter", "Red / 2 kg" */
    public function getLabelAttribute(): string
    {
        return $this->values->pluck('value')->implode(' / ');
    }

    /** Variant image if it has one, otherwise the parent product image. */
    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            return asset('upload/images/' . $this->image);
        }
        return $this->product->image_url;
    }

    /** Price the customer pays with wallet/refer balance (falls back to sale price). */
    public function getWalletPriceAttribute(): int
    {
        return (int) ($this->actual_price ?: $this->sale_price);
    }

    public function getDiscountPercentAttribute(): int
    {
        return ($this->actual_price && $this->actual_price > $this->sale_price)
            ? (int) round(($this->actual_price - $this->sale_price) / $this->actual_price * 100)
            : 0;
    }
}
