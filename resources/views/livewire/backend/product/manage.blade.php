<div class="container-fluid py-4">
    <form wire:submit.prevent="save">
        <div class="row">
            <!-- Left Column: Main Content -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 fw-bold text-primary">Product Information</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Product Title</label>
                            <input type="text" wire:model.live="name"
                                class="form-control @error('name') is-invalid @enderror" placeholder="Enter name">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small text-muted">Slug (Auto-generated)</label>
                            <input type="text" wire:model="slug"
                                class="form-control @error('slug') is-invalid @enderror">
                        </div>
                        <div class="mb-0" wire:ignore>
                            <label class="form-label fw-bold small">Description</label>
                            <livewire:quill-text-editor wire:model.live="description" theme="snow" />
                            <style>
                                .ql-editor {
                                    min-height: 400px;
                                }
                            </style>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 fw-bold text-primary">Product Type</div>
                    <div class="card-body d-flex gap-4 flex-wrap">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" wire:model.live="type" value="simple" id="typeSimple">
                            <label class="form-check-label fw-bold" for="typeSimple">Simple product <span class="d-block small text-muted fw-normal">One price, one stock (e.g. a single packet).</span></label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" wire:model.live="type" value="variable" id="typeVariable">
                            <label class="form-check-label fw-bold" for="typeVariable">Variable product <span class="d-block small text-muted fw-normal">Sizes / units like 1 kg, 2 kg, 1 L, 2 L — each with its own price, stock and image.</span></label>
                        </div>
                    </div>
                </div>

                @if($type === 'simple')
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 fw-bold text-primary">Pricing & Inventory</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Sale Price</label>
                                <input type="number" wire:model="sale_price"
                                    class="form-control @error('sale_price') is-invalid @enderror">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Actual Price</label>
                                <input type="number" wire:model="actual_price" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Stock Quantity</label>
                                <input type="number" min="0" step="1" wire:model="quantity"
                                    class="form-control @error('quantity') is-invalid @enderror" placeholder="e.g. 100">
                                @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">Units available. Goes down when customers order; hits 0 = Out of Stock.</div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">% Off</label>
                                <input type="number" wire:model="off" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold small">Points</label>
                                <input type="number" wire:model="point" class="form-control">
                            </div>
                        </div>
                    </div>
                </div>
                @else
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 fw-bold text-primary">Variations</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Attribute Set</label>
                            <select wire:model.live="attribute_set_id" class="form-select @error('attribute_set_id') is-invalid @enderror">
                                <option value="">Select attribute set...</option>
                                @foreach($attributeSets as $as)
                                    <option value="{{ $as->id }}">{{ $as->name }}</option>
                                @endforeach
                            </select>
                            @error('attribute_set_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if($attributeSets->isEmpty())
                                <div class="form-text text-danger">No attribute sets yet. Create attributes, values and a set from the Products menu first.</div>
                            @endif
                        </div>

                        @if($set)
                            @foreach($set->attributes as $attr)
                                <div class="mb-3">
                                    <div class="fw-bold small mb-1">{{ $attr->name }}</div>
                                    @forelse($attr->values as $val)
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" wire:model="selectedValues.{{ $attr->id }}" value="{{ $val->id }}" id="val{{ $val->id }}">
                                            <label class="form-check-label" for="val{{ $val->id }}">{{ $val->value }}</label>
                                        </div>
                                    @empty
                                        <span class="text-muted small">No values for this attribute yet (add them under Attribute Values).</span>
                                    @endforelse
                                </div>
                            @endforeach
                            @error('selectedValues') <div class="text-danger small mb-2">{{ $message }}</div> @enderror
                            <button type="button" wire:click="generateVariants" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-magic me-1"></i> Generate / Update Variations
                            </button>
                            <span class="small text-muted ms-2">Existing prices are kept when you add more values.</span>
                        @endif

                        @error('variants') <div class="text-danger small mt-2">{{ $message }}</div> @enderror

                        @if(count($variants))
                        <div class="table-responsive mt-3">
                            <table class="table table-bordered align-middle small mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Variation</th><th style="width:110px">Sale price</th><th style="width:110px">Actual price</th>
                                        <th style="width:90px">Stock qty</th><th style="width:70px">In stock</th>
                                        <th style="width:80px">Points</th><th style="width:120px">SKU</th><th style="width:130px">Image</th><th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($variants as $i => $row)
                                    <tr wire:key="variant-{{ $i }}-{{ implode('-', $row['value_ids']) }}">
                                        <td class="fw-bold">{{ $row['label'] }}</td>
                                        <td>
                                            <input type="number" min="0" wire:model="variants.{{ $i }}.sale_price" class="form-control form-control-sm @error('variants.'.$i.'.sale_price') is-invalid @enderror">
                                        </td>
                                        <td><input type="number" min="0" wire:model="variants.{{ $i }}.actual_price" class="form-control form-control-sm"></td>
                                        <td><input type="number" min="0" wire:model="variants.{{ $i }}.quantity" class="form-control form-control-sm @error('variants.'.$i.'.quantity') is-invalid @enderror"></td>
                                        <td class="text-center"><div class="form-check form-switch d-inline-block"><input class="form-check-input" type="checkbox" wire:model="variants.{{ $i }}.is_stock"></div></td>
                                        <td><input type="number" min="0" wire:model="variants.{{ $i }}.point" class="form-control form-control-sm"></td>
                                        <td><input type="text" wire:model="variants.{{ $i }}.sku" class="form-control form-control-sm"></td>
                                        <td>
                                            @if(!empty($variantImages[$i]))
                                                <img src="{{ $variantImages[$i]->temporaryUrl() }}" width="36" height="36" class="rounded border mb-1" style="object-fit:cover">
                                            @elseif(!empty($row['image']))
                                                <img src="{{ asset('upload/images/'.$row['image']) }}" width="36" height="36" class="rounded border mb-1" style="object-fit:cover">
                                            @endif
                                            <input type="file" wire:model="variantImages.{{ $i }}" class="form-control form-control-sm">
                                            @error('variantImages.'.$i) <span class="text-danger">{{ $message }}</span> @enderror
                                        </td>
                                        <td><button type="button" wire:click="removeVariant({{ $i }})" class="btn btn-sm btn-outline-danger border-0" title="Remove"><i class="fas fa-trash"></i></button></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="form-text">Leave "In stock" off or stock at 0 to hide a variation from customers. Customers pick one variation, so the shop shows the lowest price as "From ৳…".</div>
                        @endif
                    </div>
                </div>
                @endif
            </div>

            <!-- Right Column: Sidebar -->
            <div class="col-lg-4">
                <!-- Status Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        @if($type === 'simple')
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" wire:model="is_stock" id="stockSwitch">
                            <label class="form-check-label fw-bold" for="stockSwitch">In Stock</label>
                        </div>
                        @else
                        <div class="small text-muted mb-2"><i class="fas fa-info-circle me-1"></i> Stock is managed per variation.</div>
                        @endif
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" wire:model="is_percentage" id="percSwitch">
                            <label class="form-check-label fw-bold" for="percSwitch">Partner Percentage</label>
                        </div>
                        <hr>
                        <button type="submit" class="btn btn-primary w-100 py-2">
                            <span wire:loading class="spinner-border spinner-border-sm me-1"></span>
                            {{ $isEditMode ? 'Update Product' : 'Publish Product' }}
                        </button>
                    </div>
                </div>

                <!-- Media Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 fw-bold small">Product Image</div>
                    <div class="card-body text-center">
                        @if($image)
                            <img src="{{ $image->temporaryUrl() }}" class="img-fluid rounded border mb-2">
                        @elseif($oldImage)
                            <img src="{{ asset('upload/images/' . $oldImage) }}" class="img-fluid rounded border mb-2">
                        @else
                            <div class="py-4 border rounded bg-light text-muted mb-2">
                                <i class="fas fa-image fa-3x"></i><br>No Image Selected
                            </div>
                        @endif
                        <input type="file" wire:model="image" class="form-control form-control-sm">
                        @error('image') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Categories Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white py-3 fw-bold small">Categories</div>
                    <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                        @foreach($categories as $parent)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" wire:model="selectedCategories"
                                    value="{{ $parent->id }}" id="cat{{ $parent->id }}">
                                <label class="form-check-label fw-bold"
                                    for="cat{{ $parent->id }}">{{ $parent->name }}</label>
                            </div>
                            @foreach($parent->sub as $sub)
                                <div class="form-check ms-3">
                                    <input class="form-check-input" type="checkbox" wire:model="selectedCategories"
                                        value="{{ $sub->id }}" id="cat{{ $sub->id }}">
                                    <label class="form-check-label small" for="cat{{ $sub->id }}">{{ $sub->name }}</label>
                                </div>
                            @endforeach
                        @endforeach
                        @error('selectedCategories') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>
    </form>

</div>