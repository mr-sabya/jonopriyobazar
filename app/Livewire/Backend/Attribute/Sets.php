<?php

namespace App\Livewire\Backend\Attribute;

use App\Models\Attribute;
use App\Models\AttributeSet;
use App\Models\Product;
use Livewire\Component;

class Sets extends Component
{
    public $setId = null;
    public $name = '';
    public $selected = [];

    public function save()
    {
        $this->authorize('products');
        $this->validate([
            'name' => 'required|string|max:100',
            'selected' => 'required|array|min:1',
        ], ['selected.required' => 'Pick at least one attribute for this set.', 'selected.min' => 'Pick at least one attribute for this set.']);

        $set = AttributeSet::updateOrCreate(['id' => $this->setId], ['name' => trim($this->name)]);
        $set->attributes()->sync($this->selected);

        session()->flash('success', $this->setId ? 'Attribute set updated.' : 'Attribute set added.');
        $this->cancel();
    }

    public function edit($id)
    {
        $set = AttributeSet::with('attributes')->findOrFail($id);
        $this->setId = $set->id;
        $this->name = $set->name;
        $this->selected = $set->attributes->pluck('id')->map(fn($i) => (string) $i)->all();
    }

    public function cancel()
    {
        $this->reset(['setId', 'name', 'selected']);
        $this->resetValidation();
    }

    public function delete($id)
    {
        $this->authorize('products');
        if (Product::where('attribute_set_id', $id)->exists()) {
            session()->flash('error', 'This set is used by products and cannot be deleted.');
            return;
        }
        AttributeSet::findOrFail($id)->delete();
        session()->flash('success', 'Attribute set deleted.');
    }

    public function render()
    {
        return view('livewire.backend.attribute.sets', [
            'sets' => AttributeSet::with('attributes')->withCount('attributes')->orderBy('name')->get(),
            'attributes' => Attribute::orderBy('name')->get(),
        ]);
    }
}
