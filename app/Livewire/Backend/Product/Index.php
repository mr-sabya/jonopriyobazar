<?php

namespace App\Livewire\Backend\Product;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Illuminate\Support\Facades\File;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $search = '';
    public $perPage = 25;

    // Filters
    public $stock = '';        // '', in, out
    public $category = '';     // category id
    public $discount = '';     // '', yes, no
    public $points = '';       // '', yes, no
    public $image = '';        // '', yes, no
    public $type = '';         // '', simple, variable
    public $minPrice = '';
    public $maxPrice = '';
    public $sort = 'newest';

    // Bulk selection
    public $selected = [];
    public $selectPage = false;

    protected $paginationTheme = 'bootstrap';

    /** Sort key => [label, applier] is resolved in applySort(); labels are used by the view. */
    public const SORTS = [
        'newest'        => 'Newest first',
        'oldest'        => 'Oldest first',
        'name_asc'      => 'Name (A-Z)',
        'name_desc'     => 'Name (Z-A)',
        'price_low'     => 'Price: Low to High',
        'price_high'    => 'Price: High to Low',
        'discount_high' => 'Biggest discount %',
        'points_high'   => 'Most points',
        'sold_high'     => 'Best selling',
        'sold_low'      => 'Least selling',
        'wish_high'     => 'Most wishlisted',
        'out_first'     => 'Out of stock first',
        'in_first'      => 'In stock first',
    ];

    public function updated($name)
    {
        if ($name !== 'selected' && $name !== 'selectPage') {
            $this->resetPage();
            $this->selected = [];
            $this->selectPage = false;
        }
    }

    public function updatedSelectPage($value)
    {
        $this->selected = $value
            ? $this->query()->paginate($this->perPage)->pluck('id')->map(fn($id) => (string) $id)->all()
            : [];
    }

    public function setStockFilter($value)
    {
        $this->stock = $value;
        $this->updated('stock');
    }

    public function resetFilters()
    {
        $this->reset(['search', 'stock', 'category', 'discount', 'points', 'image', 'type', 'minPrice', 'maxPrice']);
        $this->sort = 'newest';
        $this->selected = [];
        $this->selectPage = false;
        $this->resetPage();
    }

    /** Clicking a column header toggles between its two sort directions. */
    public function sortBy($asc, $desc)
    {
        $this->sort = $this->sort === $asc ? $desc : $asc;
        $this->resetPage();
    }

    public function toggleStock($id)
    {
        $this->authorize('products');
        $product = Product::findOrFail($id);
        $product->update(['is_stock' => !$product->is_stock]);
    }

    public function bulkStock($inStock)
    {
        $this->authorize('products');
        if (empty($this->selected)) {
            return;
        }
        $count = Product::whereIn('id', $this->selected)->update(['is_stock' => (bool) $inStock]);
        $this->selected = [];
        $this->selectPage = false;
        session()->flash('success', $count . ' product(s) marked ' . ($inStock ? 'In Stock' : 'Out of Stock') . '.');
    }

    public function delete($id)
    {
        $this->authorize('products');
        $product = Product::findOrFail($id);

        if ($product->image) {
            $path = public_path('upload/images/' . $product->image);
            if (File::exists($path)) { File::delete($path); }
        }

        $product->delete();
        session()->flash('success', 'Product deleted successfully.');
    }

    private function query()
    {
        $q = Product::query()
            ->with('categories')
            ->withCount('wishlists')
            ->withCount('variants')
            ->withCount(['variants as variants_in_stock' => fn($v) => $v->where('is_stock', 1)])
            ->withMin('variants as var_min', 'sale_price')
            ->withMax('variants as var_max', 'sale_price')
            ->withSum('orderItems as sold_qty', 'quantity')
            ->withCount('orderItems as order_count');

        if (trim($this->search) !== '') {
            $term = trim($this->search);
            $q->where(function ($w) use ($term) {
                $w->where('name', 'like', "%{$term}%")
                  ->orWhere('slug', 'like', "%{$term}%")
                  ->orWhere('id', $term);
            });
        }

        if ($this->type !== '') { $q->where('type', $this->type); }

        if ($this->stock === 'in') { $q->where('is_stock', 1); }
        if ($this->stock === 'out') { $q->where('is_stock', 0); }

        if ($this->category !== '') {
            $q->whereHas('categories', fn($c) => $c->where('categories.id', $this->category));
        }

        if ($this->discount === 'yes') { $q->whereColumn('actual_price', '>', 'sale_price'); }
        if ($this->discount === 'no') {
            $q->where(fn($w) => $w->whereNull('actual_price')->orWhereColumn('actual_price', '<=', 'sale_price'));
        }

        if ($this->points === 'yes') { $q->where('point', '>', 0); }
        if ($this->points === 'no') { $q->where('point', 0); }

        if ($this->image === 'yes') { $q->where('image', '!=', ''); }
        if ($this->image === 'no') { $q->where(fn($w) => $w->whereNull('image')->orWhere('image', '')); }

        if (is_numeric($this->minPrice)) { $q->where('sale_price', '>=', $this->minPrice); }
        if (is_numeric($this->maxPrice)) { $q->where('sale_price', '<=', $this->maxPrice); }

        switch ($this->sort) {
            case 'oldest':        $q->orderBy('id', 'asc'); break;
            case 'name_asc':      $q->orderBy('name', 'asc'); break;
            case 'name_desc':     $q->orderBy('name', 'desc'); break;
            case 'price_low':     $q->orderBy('sale_price', 'asc'); break;
            case 'price_high':    $q->orderBy('sale_price', 'desc'); break;
            case 'discount_high': $q->orderByRaw('(actual_price - sale_price) / NULLIF(actual_price, 0) DESC'); break;
            case 'points_high':   $q->orderBy('point', 'desc'); break;
            case 'sold_high':     $q->orderByRaw('COALESCE(sold_qty, 0) DESC'); break;
            case 'sold_low':      $q->orderByRaw('COALESCE(sold_qty, 0) ASC'); break;
            case 'wish_high':     $q->orderBy('wishlists_count', 'desc'); break;
            case 'out_first':     $q->orderBy('is_stock', 'asc'); break;
            case 'in_first':      $q->orderBy('is_stock', 'desc'); break;
            default:              $q->orderBy('id', 'desc');
        }

        return $q->orderBy('id', 'desc');
    }

    public function render()
    {
        $stats = Product::selectRaw('COUNT(*) as total')
            ->selectRaw('SUM(is_stock = 1) as in_stock')
            ->selectRaw('SUM(is_stock = 0) as out_stock')
            ->selectRaw('SUM(actual_price > sale_price) as discounted')
            ->first();

        return view('livewire.backend.product.index', [
            'products'   => $this->query()->paginate($this->perPage),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'stats'      => $stats,
            'sorts'      => self::SORTS,
        ]);
    }
}
