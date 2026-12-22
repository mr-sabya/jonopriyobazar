<div>
    <style>
        .pstat { border: 1px solid #eef0f3; border-radius: 12px; padding: 14px 16px; background: #fff; cursor: pointer; transition: box-shadow .2s, border-color .2s; height: 100%; }
        .pstat:hover { box-shadow: 0 6px 16px rgba(0,0,0,.06); }
        .pstat.active { border-color: #0d6efd; box-shadow: 0 0 0 2px rgba(13,110,253,.15); }
        .pstat .num { font-size: 24px; font-weight: 700; line-height: 1.1; }
        .pstat .lbl { font-size: 12px; color: #6c757d; text-transform: uppercase; letter-spacing: .4px; }
        .pstat .ico { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; }
        .ptable th { font-size: 12px; text-transform: uppercase; letter-spacing: .4px; color: #6c757d; white-space: nowrap; }
        .ptable td { font-size: 13.5px; }
        .ptable th.sortable { cursor: pointer; user-select: none; }
        .ptable th.sortable:hover { color: #0d6efd; }
        .pthumb { width: 52px; height: 52px; object-fit: cover; border-radius: 8px; border: 1px solid #eee; background: #fafafa; }
        .stock-pill { border: 0; border-radius: 50px; padding: 4px 12px; font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
        .stock-pill.in { background: #e6f6ec; color: #198754; }
        .stock-pill.out { background: #fdeaea; color: #dc3545; }
        .stock-pill:hover { filter: brightness(.95); }
        .mini-metric { display: inline-flex; align-items: center; gap: 4px; font-size: 12px; color: #495057; background: #f4f6f8; border-radius: 6px; padding: 2px 7px; margin: 1px 2px 1px 0; white-space: nowrap; }
        .pfilters label { font-size: 11px; text-transform: uppercase; letter-spacing: .4px; color: #6c757d; margin-bottom: 2px; }
        tr.row-out { background: #fffafa; }
    </style>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show py-2" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary cards (click to filter) --}}
    <div class="row g-3 mb-3">
        <div class="col-6 col-lg-3">
            <div class="pstat {{ $stock === '' ? 'active' : '' }}" wire:click="setStockFilter('')">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="num">{{ number_format($stats->total) }}</div><div class="lbl">Total products</div></div>
                    <div class="ico bg-primary bg-opacity-10 text-primary"><i class="fas fa-boxes"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pstat {{ $stock === 'in' ? 'active' : '' }}" wire:click="setStockFilter('in')">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="num text-success">{{ number_format($stats->in_stock) }}</div><div class="lbl">In stock</div></div>
                    <div class="ico bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pstat {{ $stock === 'out' ? 'active' : '' }}" wire:click="setStockFilter('out')">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="num text-danger">{{ number_format($stats->out_stock) }}</div><div class="lbl">Out of stock</div></div>
                    <div class="ico bg-danger bg-opacity-10 text-danger"><i class="fas fa-times-circle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="pstat {{ $discount === 'yes' ? 'active' : '' }}" wire:click="$set('discount', '{{ $discount === 'yes' ? '' : 'yes' }}')">
                <div class="d-flex justify-content-between align-items-center">
                    <div><div class="num text-warning">{{ number_format($stats->discounted) }}</div><div class="lbl">On discount</div></div>
                    <div class="ico bg-warning bg-opacity-10 text-warning"><i class="fas fa-percent"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 fw-bold text-primary">Product Inventory</h5>
            @can('products')
                <a href="{{ route('admin.products.create') }}" wire:navigate class="btn btn-primary btn-sm px-3">
                    <i class="fas fa-plus me-1"></i> Add Product
                </a>
            @endcan
        </div>

        <div class="card-body">
            {{-- Filters --}}
            <div class="row g-2 pfilters mb-3">
                <div class="col-lg-4 col-md-6">
                    <label>Search</label>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                            placeholder="Name, slug or ID...">
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <label>Stock</label>
                    <select wire:model.live="stock" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="in">In stock</option>
                        <option value="out">Out of stock</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-6">
                    <label>Category</label>
                    <select wire:model.live="category" class="form-select form-select-sm">
                        <option value="">All categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label>Type</label>
                    <select wire:model.live="type" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="simple">Simple</option>
                        <option value="variable">Variable</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label>Discount</label>
                    <select wire:model.live="discount" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="yes">On discount</option>
                        <option value="no">No discount</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label>Points</label>
                    <select wire:model.live="points" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="yes">Has points</option>
                        <option value="no">No points</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label>Image</label>
                    <select wire:model.live="image" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="yes">Has image</option>
                        <option value="no">Missing image</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label>Min price</label>
                    <input type="number" min="0" wire:model.live.debounce.500ms="minPrice" class="form-control form-control-sm" placeholder="0">
                </div>
                <div class="col-lg-2 col-md-4 col-6">
                    <label>Max price</label>
                    <input type="number" min="0" wire:model.live.debounce.500ms="maxPrice" class="form-control form-control-sm" placeholder="Any">
                </div>
                <div class="col-lg-3 col-md-6 col-6">
                    <label>Sort by</label>
                    <select wire:model.live="sort" class="form-select form-select-sm">
                        @foreach($sorts as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-lg-1 col-md-3 col-6">
                    <label>Rows</label>
                    <select wire:model.live="perPage" class="form-select form-select-sm">
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                </div>
                <div class="col-lg-2 col-md-3 col-12 d-flex align-items-end">
                    <button type="button" wire:click="resetFilters" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="fas fa-undo me-1"></i> Reset
                    </button>
                </div>
            </div>

            {{-- Bulk bar --}}
            @if(count($selected))
                @can('products')
                    <div class="alert alert-primary py-2 d-flex flex-wrap align-items-center gap-2 mb-3">
                        <strong>{{ count($selected) }}</strong> selected
                        <button class="btn btn-success btn-sm" wire:click="bulkStock(1)"><i class="fas fa-check me-1"></i> Mark In Stock</button>
                        <button class="btn btn-danger btn-sm" wire:click="bulkStock(0)"><i class="fas fa-ban me-1"></i> Mark Out of Stock</button>
                        <button class="btn btn-link btn-sm ms-auto" wire:click="$set('selected', [])">Clear</button>
                    </div>
                @endcan
            @endif

            <div class="d-flex justify-content-between align-items-center mb-2 small text-muted">
                <span>Showing {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} of {{ number_format($products->total()) }} products</span>
                <span wire:loading class="text-primary"><i class="fas fa-spinner fa-spin me-1"></i> Loading...</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle ptable">
                    <thead class="table-light">
                        <tr>
                            <th style="width:30px">
                                <input type="checkbox" class="form-check-input" wire:model.live="selectPage">
                            </th>
                            <th class="sortable" wire:click="sortBy('oldest','newest')">ID</th>
                            <th>Image</th>
                            <th class="sortable" wire:click="sortBy('name_asc','name_desc')">Product</th>
                            <th class="sortable" wire:click="sortBy('price_low','price_high')">Price</th>
                            <th class="sortable" wire:click="sortBy('in_first','out_first')">Stock</th>
                            <th>Categories</th>
                            <th class="sortable" wire:click="sortBy('sold_high','sold_low')">Performance</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            @php
                                $hasDiscount = $product->actual_price && $product->actual_price > $product->sale_price;
                                $discPct = $hasDiscount ? round(($product->actual_price - $product->sale_price) / $product->actual_price * 100) : 0;
                                $pack = $product->getRawOriginal('quantity');
                            @endphp
                            <tr wire:key="p-{{ $product->id }}" class="{{ $product->is_stock ? '' : 'row-out' }}">
                                <td><input type="checkbox" class="form-check-input" value="{{ $product->id }}" wire:model.live="selected"></td>
                                <td class="text-muted">#{{ $product->id }}</td>
                                <td>
                                    <img src="{{ $product->image_url }}" onerror="this.onerror=null;this.src='{{ $product->image_fallback_url }}'" class="pthumb" loading="lazy" alt="">
                                </td>
                                <td style="min-width:220px">
                                    <div class="fw-bold">{{ $product->name }}</div>
                                    @if($product->type === 'variable')<span class="badge bg-info bg-opacity-10 text-info border border-info">Variable &middot; {{ $product->variants_count }} variations</span>@endif
                                    <div class="small text-muted">{{ $product->slug }}</div>
                                    <div class="small text-muted"><i class="far fa-clock me-1"></i>{{ $product->created_at?->format('d M Y') }}</div>
                                </td>
                                <td style="min-width:110px">
                                    @if($product->type === 'variable' && $product->variants_count)
                                        <div class="text-primary fw-bold">৳{{ number_format($product->var_min) }}@if($product->var_max != $product->var_min) – ৳{{ number_format($product->var_max) }}@endif</div>
                                    @else
                                    <div class="text-primary fw-bold">৳{{ number_format($product->sale_price) }}</div>
                                    @endif
                                    @if($hasDiscount && $product->type !== 'variable')
                                        <del class="text-muted small">৳{{ number_format($product->actual_price) }}</del>
                                        <span class="badge bg-danger">{{ $discPct }}% off</span>
                                        <div class="small text-success">Save ৳{{ number_format($product->actual_price - $product->sale_price) }}</div>
                                    @endif
                                </td>
                                <td style="min-width:120px">
                                    @can('products')
                                        <button type="button" wire:click="toggleStock({{ $product->id }})"
                                            class="stock-pill {{ $product->is_stock ? 'in' : 'out' }}"
                                            title="Click to toggle stock status">
                                            <i class="fas {{ $product->is_stock ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                            {{ $product->is_stock ? 'In Stock' : 'Out of Stock' }}
                                        </button>
                                    @else
                                        <span class="stock-pill {{ $product->is_stock ? 'in' : 'out' }}">{{ $product->is_stock ? 'In Stock' : 'Out of Stock' }}</span>
                                    @endcan
                                    @if($product->type === 'variable')
                                        <div class="small text-muted mt-1">{{ $product->variants_in_stock }}/{{ $product->variants_count }} variations in stock</div>
                                    @elseif($pack !== '' && $pack !== null)
                                        <div class="small text-muted mt-1">Qty: {{ (int) $pack }}</div>
                                    @endif
                                </td>
                                <td style="max-width:200px">
                                    @forelse($product->categories as $cat)
                                        <span class="badge bg-light text-dark border me-1 mb-1">{{ $cat->name }}</span>
                                    @empty
                                        <span class="text-muted small">—</span>
                                    @endforelse
                                </td>
                                <td style="min-width:150px">
                                    <span class="mini-metric" title="Units sold"><i class="fas fa-shopping-bag text-success"></i> {{ (int) $product->sold_qty }} sold</span>
                                    <span class="mini-metric" title="Orders containing this product"><i class="fas fa-receipt text-primary"></i> {{ $product->order_count }} orders</span>
                                    <span class="mini-metric" title="Added to wishlists"><i class="fas fa-heart text-danger"></i> {{ $product->wishlists_count }}</span>
                                    <span class="mini-metric" title="Reward points"><i class="fas fa-coins text-warning"></i> {{ $product->point }} pts</span>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group">
                                        @can('products')
                                            <a href="{{ route('admin.products.edit', $product->id) }}" wire:navigate
                                                class="btn btn-sm btn-outline-secondary border-0" title="Edit"><i
                                                    class="fas fa-edit"></i></a>
                                            <button
                                                onclick="confirm('Delete this product?') || event.stopImmediatePropagation()"
                                                wire:click="delete({{ $product->id }})"
                                                class="btn btn-sm btn-outline-danger border-0" title="Delete"><i
                                                    class="fas fa-trash"></i></button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                    No products match these filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $products->links() }}</div>
        </div>
    </div>
</div>
