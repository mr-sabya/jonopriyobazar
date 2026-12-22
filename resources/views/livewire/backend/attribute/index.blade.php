<div>
    @if (session()->has("success"))<div class="alert alert-success py-2">{{ session("success") }}</div>@endif
    @if (session()->has("error"))<div class="alert alert-danger py-2">{{ session("error") }}</div>@endif
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold text-primary">{{ $attributeId ? 'Edit Attribute' : 'Add Attribute' }}</div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <label class="form-label fw-bold small">Attribute name</label>
                        <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Weight, Volume, Size, Color">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Then add its values (1 kg, 2 L ...) from <em>Attribute Values</em>.</div>
                        <div class="mt-3 d-flex gap-2">
                            <button class="btn btn-primary btn-sm px-3">{{ $attributeId ? 'Update' : 'Add' }}</button>
                            @if($attributeId) <button type="button" wire:click="cancel" class="btn btn-light btn-sm">Cancel</button> @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold">All Attributes</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Name</th><th>Values</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            @forelse($attributes as $attr)
                            <tr wire:key="a-{{ $attr->id }}">
                                <td class="fw-bold">{{ $attr->name }}<div class="small text-muted">{{ $attr->slug }}</div></td>
                                <td>
                                    @forelse($attr->values as $v)<span class="badge bg-light text-dark border me-1">{{ $v->value }}</span>@empty<span class="text-muted small">No values yet</span>@endforelse
                                </td>
                                <td class="text-end">
                                    <button wire:click="edit({{ $attr->id }})" class="btn btn-sm btn-outline-secondary border-0"><i class="fas fa-edit"></i></button>
                                    <button onclick="confirm('Delete this attribute and all its values?') || event.stopImmediatePropagation()" wire:click="delete({{ $attr->id }})" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No attributes yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
