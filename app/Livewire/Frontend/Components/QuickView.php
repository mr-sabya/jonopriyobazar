<?php

namespace App\Livewire\Frontend\Components;

use App\Models\Cart;
use Livewire\Component;
use App\Models\Product;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

class QuickView extends Component
{
    public $product;
    public $quantity = 1;
    public $variantId = null;

    #[On('loadQuickView')]
    public function loadProduct($productId)
    {
        $this->product = Product::findOrFail($productId);
        $this->quantity = 1;
        $this->variantId = null;

        if ($this->product->isVariable()) {
            $first = $this->product->variants()->with('values')->get()->firstWhere('is_stock', true);
            $this->variantId = $first?->id;
        }

        // Trigger the Bootstrap Modal via JavaScript
        $this->dispatch('show-quickview-modal');
    }

    public function selectVariant($id)
    {
        $variant = $this->product->variants()->find($id);
        if ($variant && $variant->is_stock) {
            $this->variantId = $variant->id;
            $this->quantity = 1;
        }
    }

    private function currentVariant()
    {
        return ($this->product && $this->product->isVariable() && $this->variantId)
            ? $this->product->variants()->with('values')->find($this->variantId)
            : null;
    }

    public function increment()
    {
        $limit = $this->product->isVariable()
            ? ($this->currentVariant()?->quantity ?? 0)
            : $this->product->quantity;

        // Check stock availability before incrementing
        if ($this->quantity < $limit) {
            $this->quantity++;
        } else {
            $this->dispatch('swal', [
                'icon' => 'error',
                'title' => 'Maximum available stock reached.'
            ]);
        }
    }

    public function decrement()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        // 1. Check if user is logged in
        if (!Auth::check()) {
            $this->dispatch('swal', [
                'icon' => 'error',
                'title' => 'Please login to add items to cart'
            ]);
            return;
        }

        if ($this->product->isVariable() && !$this->variantId) {
            $this->dispatch('swal', ['icon' => 'error', 'title' => 'Please choose an option first']);
            return;
        }

        // 2. Call the Cart Model logic (Matches your Product component)
        $result = Cart::add($this->product->id, $this->quantity, $this->variantId);

        // 3. Handle results
        if ($result === 'out_of_stock') {
            $this->dispatch('swal', [
                'icon' => 'error',
                'title' => 'Not enough stock available!'
            ]);
        } elseif ($result) {
            // Success logic
            $this->dispatch('hide-quickview-modal');
            $this->dispatch('cartUpdated');

            // Optional: Open the side cart automatically
            // $this->dispatch('openSideCart');

            $this->dispatch('swal', [
                'icon' => 'success',
                'title' => 'Product added to bag!'
            ]);
        } else {
            $this->dispatch('swal', [
                'icon' => 'error',
                'title' => 'Failed to add product to bag!'
            ]);
        }
    }

    public function render()
    {
        return view('livewire.frontend.components.quick-view', [
            'variants' => ($this->product && $this->product->isVariable())
                ? $this->product->variants()->with('values')->get()
                : collect(),
            'variant' => $this->currentVariant(),
        ]);
    }
}
