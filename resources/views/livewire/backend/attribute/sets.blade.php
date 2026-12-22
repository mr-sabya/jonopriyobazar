<div>
    @if (session()->has("success"))<div class="alert alert-success py-2">{{ session("success") }}</div>@endif
    @if (session()->has("error"))<div class="alert alert-danger py-2">{{ session("error") }}</div>@endif
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold text-primary">{{ $setId ? 'Edit Attribute Set' : 'Add Attribute Set' }}</div>
                <div class="card-body">
                    <form wire:submit.prevent="save">
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Set name</label>
                            <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g. Grocery by weight, Beverage">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Attributes in this set</label>
                            @forelse($attributes as $a)
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" wire:model="selected" value="{{ $a->id }}" id="sa{{ $a->id }}">
                                    <label class="form-check-label" for="sa{{ $a->id }}">{{ $a->name }}</label>
                                </div>
                            @empty
                                <div class="text-muted small">Create attributes first.</div>
                            @endforelse
                            @error('selected') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm px-3">{{ $setId ? 'Update' : 'Add' }}</button>
                            @if($setId) <button type="button" wire:click="cancel" class="btn btn-light btn-sm">Cancel</button> @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 fw-bold">All Attribute Sets</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>Set</th><th>Attributes</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                            @forelse($sets as $set)
                            <tr wire:key="s-{{ $set->id }}">
                                <td class="fw-bold">{{ $set->name }}</td>
                                <td>@foreach($set->attributes as $a)<span class="badge bg-light text-dark border me-1">{{ $a->name }}</span>@endforeach</td>
                                <td class="text-end">
                                    <button wire:click="edit({{ $set->id }})" class="btn btn-sm btn-outline-secondary border-0"><i class="fas fa-edit"></i></button>
                                    <button onclick="confirm('Delete this set?') || event.stopImmediatePropagation()" wire:click="delete({{ $set->id }})" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No attribute sets yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
