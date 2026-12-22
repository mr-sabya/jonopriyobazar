<div>
    @if (session()->has("success"))<div class="alert alert-success py-2">{{ session("success") }}</div>@endif
    @if (session()->has("error"))<div class="alert alert-danger py-2">{{ session("error") }}</div>@endif
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold text-primary">{{ $valueId ? 'Edit Value' : 'Add Attribute Value' }}</div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Attribute</label>
                            <select wire:model="attribute_id" class="form-select @error('attribute_id') is-invalid @enderror">
                                <option value="">Select attribute...</option>
                                @foreach($attributes as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                            </select>
                            @error('attribute_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Value</label>
                            <input type="text" wire:model="value" class="form-control @error('value') is-invalid @enderror" placeholder="e.g. 1 kg, 500 g, 2 Liter">
                            @error('value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Sort order</label>
                            <input type="number" min="0" wire:model="sort_order" class="form-control">
                            <div class="form-text">Smaller number shows first.</div>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm px-3">{{ $valueId ? 'Update' : 'Add' }}</button>
                            @if($valueId) <button type="button" wire:click="cancel" class="btn btn-light btn-sm">Cancel</button> @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <span class="fw-bold">All Values</span>
                    <select wire:model.live="filter" class="form-select form-select-sm w-auto">
                        <option value="">All attributes</option>
                        @foreach($attributes as $a)<option value="{{ $a->id }}">{{ $a->name }}</option>@endforeach
                    </select>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Attribute</th><th>Value</th><th>Order</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            @forelse($values as $v)
                            <tr wire:key="v-{{ $v->id }}">
                                <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $v->attribute->name ?? '-' }}</span></td>
                                <td class="fw-bold">{{ $v->value }}</td>
                                <td class="text-muted">{{ $v->sort_order }}</td>
                                <td class="text-end">
                                    <button wire:click="edit({{ $v->id }})" class="btn btn-sm btn-outline-secondary border-0"><i class="fas fa-edit"></i></button>
                                    <button onclick="confirm('Delete this value?') || event.stopImmediatePropagation()" wire:click="delete({{ $v->id }})" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No values yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
