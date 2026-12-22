<?php

namespace App\Livewire\Backend\Attribute;

use App\Models\Attribute;
use App\Models\AttributeValue;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Values extends Component
{
    public $valueId = null;
    public $attribute_id = '';
    public $value = '';
    public $sort_order = 0;
    public $filter = '';

    public function save()
    {
        $this->authorize('products');
        $this->validate([
            'attribute_id' => 'required|exists:attributes,id',
            'value' => 'required|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $exists = AttributeValue::where('attribute_id', $this->attribute_id)
            ->where('value', trim($this->value))
            ->where('id', '!=', $this->valueId ?? 0)->exists();
        if ($exists) {
            $this->addError('value', 'This value already exists for the selected attribute.');
            return;
        }

        AttributeValue::updateOrCreate(
            ['id' => $this->valueId],
            ['attribute_id' => $this->attribute_id, 'value' => trim($this->value), 'sort_order' => (int) $this->sort_order]
        );

        session()->flash('success', $this->valueId ? 'Value updated.' : 'Value added.');
        $keep = $this->attribute_id;
        $this->cancel();
        $this->attribute_id = $keep; // handy when adding several values in a row
    }

    public function edit($id)
    {
        $v = AttributeValue::findOrFail($id);
        $this->valueId = $v->id;
        $this->attribute_id = $v->attribute_id;
        $this->value = $v->value;
        $this->sort_order = $v->sort_order;
    }

    public function cancel()
    {
        $this->reset(['valueId', 'attribute_id', 'value', 'sort_order']);
        $this->resetValidation();
    }

    public function delete($id)
    {
        $this->authorize('products');
        if (DB::table('product_variant_values')->where('attribute_value_id', $id)->exists()) {
            session()->flash('error', 'This value is used by product variations and cannot be deleted.');
            return;
        }
        AttributeValue::findOrFail($id)->delete();
        session()->flash('success', 'Value deleted.');
    }

    public function render()
    {
        $values = AttributeValue::with('attribute')
            ->when($this->filter !== '', fn($q) => $q->where('attribute_id', $this->filter))
            ->orderBy('attribute_id')->orderBy('sort_order')->orderBy('id')
            ->get();

        return view('livewire.backend.attribute.values', [
            'attributes' => Attribute::orderBy('name')->get(),
            'values' => $values,
        ]);
    }
}
