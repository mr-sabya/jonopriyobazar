<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Cart extends Model
{
    // Define fillable fields to allow mass assignment
    protected $fillable = [
        'user_id',
        'product_id',
        'variant_id',
        'quantity',
        'price'
    ];

    /**
     * Relationship with Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id');
    }

    /** "Atta" or "Atta — 2 kg" */
    public function getDisplayNameAttribute(): string
    {
        return $this->variant ? $this->product->name . ' — ' . $this->variant->label : $this->product->name;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->variant ? $this->variant->image_url : $this->product->image_url;
    }

    /** Per-unit price paid with wallet / refer balance. */
    public function getUnitActualPriceAttribute()
    {
        return $this->variant ? $this->variant->wallet_price : $this->product->actual_price;
    }

    /** Most units of this line the customer may order. */
    public function getStockLimitAttribute(): int
    {
        return (int) ($this->variant ? $this->variant->quantity : $this->product->quantity);
    }

    /**
     * Accessor to get subtotal for a specific row
     * Usage: $cartItem->subtotal
     */
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->price;
    }

    /**
     * Improved static method to add items to cart
     */
    public static function add($productId, $quantity = 1, $variantId = null)
    {
        // 1. Ensure User is Logged In (Or handle guest via session if needed)
        if (!Auth::check()) {
            return false;
        }

        $userId = Auth::id();
        $product = Product::find($productId);
        if (!$product) return false;

        // 2. Work out which price / stock applies (variation or the product itself)
        $variant = null;
        if ($product->isVariable()) {
            $variant = ProductVariant::where('product_id', $product->id)->find($variantId);
            if (!$variant) return false;                       // a variation must be chosen
            if (!$variant->is_stock) return 'out_of_stock';
            $available = $variant->quantity;
            $unitPrice = $variant->sale_price;
        } else {
            $available = $product->quantity;
            $unitPrice = $product->sale_price;
        }

        if ($available < $quantity) {
            return 'out_of_stock';
        }

        // 3. Same product + same variation already in this user's cart?
        $cartItem = self::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('variant_id', $variant?->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;

            if ($available < $newQuantity) {
                return 'out_of_stock';
            }

            $cartItem->increment('quantity', $quantity);
            $cartItem->update(['price' => $unitPrice]);

            return $cartItem;
        }

        // 4. Create new cart entry
        return self::create([
            'user_id'    => $userId,
            'product_id' => $productId,
            'variant_id' => $variant?->id,
            'quantity'   => $quantity,
            'price'      => $unitPrice,
        ]);
    }

    /**
     * Helper to get total count for the current user
     */
    public static function totalItems()
    {
        return self::where('user_id', Auth::id())->sum('quantity');
    }

    /**
     * Helper to get total amount for the current user
     */
    public static function totalAmount()
    {
        $items = self::where('user_id', Auth::id())->get();
        return $items->sum(function ($item) {
            return $item->quantity * $item->price;
        });
    }
}
