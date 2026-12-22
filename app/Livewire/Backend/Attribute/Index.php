<?php

namespace App\Livewire\Backend\Attribute;

use App\Models\Attribute;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class Index extends Component
{
    public $attributeId = null;
    public $name = '';

    public function save()
    {
        $this->authorize('products');
        $slug = Str::slug($this->name) ?: Str::random(6);

        $this->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('attributes', 'name')->ignore($this->attributeId)],
        ]);

        Attribute::updateOrCreate(
            ['id' => $this->attributeId],
            ['name' => trim($this->name), 'slug' => $this->uniqueSlug($slug)]
        );

        session()->flash('success', $this->attributeId ? 'Attribute updated.' : 'Attribute added.');
        $this->cancel();
    }

    private function uniqueSlug(string $slug): string
    {
        $base = $slug;
        $i = 2;
        while (Attribute::where('slug', $slug)->where('id', '!=', $this->attributeId ?? 0)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function edit($id)
    {
        $a = Attribute::findOrFail($id);
        $this->attributeId = $a->id;
        $this->name = $a->name;
    }

    public function cancel()
    {
        $this->reset(['attributeId', 'name']);
        $this->resetValidation();
    }

    public function delete($id)
    {
        $this->authorize('products');
        $attr = Attribute::withCount('values')->findOrFail($id);
        // Values used by an existing product variation would be removed too, so warn first.
        $used = \DB::table('product_variant_values')
            ->join('attribute_values', 'attribute_values.id', '=', 'product_variant_values.attribute_value_id')
            ->where('attribute_values.attribute_id', $id)->exists();
        if ($used) {
            session()->flash('error', 'This attribute is used by product variations and cannot be deleted.');
            return;
        }
        $attr->delete();
        session()->flash('success', 'Attribute deleted.');
    }

    public function render()
    {
        return view('livewire.backend.attribute.index', [
            'attributes' => Attribute::withCount('values')->with('values')->orderBy('name')->get(),
        ]);
    }
}
