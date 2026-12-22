<?php

namespace App\Livewire\Backend\Product;

use App\Models\AttributeSet;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Manage extends Component
{
    use WithFileUploads;

    public $productId, $isEditMode = false;
    public $name, $slug, $description, $quantity, $sale_price, $actual_price, $off, $point;
    public $is_percentage = 0, $is_stock = 1, $image, $oldImage;
    public $selectedCategories = [];

    // Variable product state
    public $type = 'simple';              // simple | variable
    public $attribute_set_id = '';
    public $selectedValues = [];          // [attribute_id => [value_id, ...]]
    public $variants = [];                // rows: id, value_ids, label, sku, sale_price, actual_price, quantity, is_stock, point, image
    public $variantImages = [];           // [row index => uploaded file]

    public function mount($productId = null)
    {
        if ($productId) {
            $this->isEditMode = true;
            $this->productId = $productId;
            $product = Product::with(['categories', 'variants.values'])->findOrFail($productId);

            $this->name = $product->name;
            $this->slug = $product->slug;
            $this->description = $product->description;
            $this->quantity = (int) $product->getRawOriginal('quantity');
            $this->sale_price = $product->sale_price;
            $this->actual_price = $product->actual_price;
            $this->off = $product->off;
            $this->point = $product->point;
            $this->is_percentage = $product->is_percentage;
            $this->is_stock = $product->is_stock;
            $this->oldImage = $product->image;
            $this->selectedCategories = $product->categories->pluck('id')->toArray();

            $this->type = $product->type ?: 'simple';
            $this->attribute_set_id = $product->attribute_set_id ?: '';

            foreach ($product->variants as $v) {
                $ids = $v->values->pluck('id')->map(fn($i) => (int) $i)->all();
                foreach ($v->values as $val) {
                    $this->selectedValues[$val->attribute_id][] = $val->id;
                }
                $this->variants[] = [
                    'id' => $v->id,
                    'value_ids' => $ids,
                    'label' => $v->label,
                    'sku' => $v->sku,
                    'sale_price' => $v->sale_price,
                    'actual_price' => $v->actual_price,
                    'quantity' => $v->quantity,
                    'is_stock' => (bool) $v->is_stock,
                    'point' => $v->point,
                    'image' => $v->image,
                ];
            }
            foreach ($this->selectedValues as $aid => $ids) {
                $this->selectedValues[$aid] = array_values(array_unique($ids));
            }
        }
    }

    public function updatedName($value)
    {
        $this->slug = Str::slug($value);
    }

    public function updatedAttributeSetId()
    {
        // A different set means different attributes: start the selection over.
        $this->selectedValues = [];
        $this->variants = [];
        $this->variantImages = [];
    }

    /** Build one variation row for every combination of the ticked values. */
    public function generateVariants()
    {
        $groups = [];
        foreach ($this->selectedValues as $attrId => $valueIds) {
            $valueIds = array_values(array_filter($valueIds));
            if ($valueIds) {
                $groups[$attrId] = $valueIds;
            }
        }
        if (!$groups) {
            $this->addError('selectedValues', 'Tick at least one value to generate variations.');
            return;
        }
        $this->resetErrorBag('selectedValues');
        ksort($groups);

        $combos = [[]];
        foreach ($groups as $valueIds) {
            $next = [];
            foreach ($combos as $combo) {
                foreach ($valueIds as $vid) {
                    $next[] = array_merge($combo, [(int) $vid]);
                }
            }
            $combos = $next;
        }

        $labels = \App\Models\AttributeValue::whereIn('id', collect($combos)->flatten()->unique())->pluck('value', 'id');

        // Keep rows (and their prices/images) that still match a combination.
        $existing = [];
        foreach ($this->variants as $i => $row) {
            $key = collect($row['value_ids'])->sort()->implode('-');
            $existing[$key] = ['row' => $row, 'index' => $i];
        }

        $newRows = [];
        $newImages = [];
        foreach ($combos as $combo) {
            $key = collect($combo)->sort()->implode('-');
            if (isset($existing[$key])) {
                $newRows[] = $existing[$key]['row'];
                if (isset($this->variantImages[$existing[$key]['index']])) {
                    $newImages[count($newRows) - 1] = $this->variantImages[$existing[$key]['index']];
                }
                continue;
            }
            $newRows[] = [
                'id' => null,
                'value_ids' => $combo,
                'label' => collect($combo)->map(fn($id) => $labels[$id] ?? '')->implode(' / '),
                'sku' => '',
                'sale_price' => '',
                'actual_price' => '',
                'quantity' => 0,
                'is_stock' => true,
                'point' => 0,
                'image' => null,
            ];
        }
        $this->variants = $newRows;
        $this->variantImages = $newImages;
    }

    public function removeVariant($index)
    {
        unset($this->variants[$index], $this->variantImages[$index]);
        $this->variants = array_values($this->variants);
        $this->variantImages = [];
    }

    private function rules_(): array
    {
        $rules = [
            'name' => 'required|string|max:255',
            'slug' => ['required', Rule::unique('products')->ignore($this->productId)],
            'selectedCategories' => 'required|array|min:1',
            'image' => $this->isEditMode ? 'nullable|image|max:1024' : 'required|image|max:1024',
            'type' => 'required|in:simple,variable',
        ];

        if ($this->type === 'variable') {
            $rules += [
                'attribute_set_id' => 'required|exists:attribute_sets,id',
                'variants' => 'required|array|min:1',
                'variants.*.sale_price' => 'required|numeric|min:0',
                'variants.*.actual_price' => 'nullable|numeric|min:0',
                'variants.*.quantity' => 'required|integer|min:0',
                'variants.*.point' => 'nullable|integer|min:0',
                'variants.*.sku' => 'nullable|string|max:100',
                'variantImages.*' => 'nullable|image|max:1024',
            ];
        } else {
            $rules += [
                'sale_price' => 'required|numeric',
                'quantity' => 'required|integer|min:0',
            ];
        }
        return $rules;
    }

    public function save()
    {
        $this->validate($this->rules_(), [
            'variants.required' => 'Generate at least one variation before saving.',
            'variants.min' => 'Generate at least one variation before saving.',
            'variants.*.sale_price.required' => 'Every variation needs a sale price.',
            'variants.*.quantity.required' => 'Every variation needs a stock quantity (0 is fine).',
        ]);

        $variable = $this->type === 'variable';

        // Zero stock always means out of stock.
        foreach ($this->variants as $i => $row) {
            $this->variants[$i]['is_stock'] = !empty($row['is_stock']) && (int) $row['quantity'] > 0;
        }

        $data = [
            'name' => $this->name,
            'slug' => $this->slug,
            'type' => $this->type,
            'attribute_set_id' => $variable ? $this->attribute_set_id : null,
            'description' => $this->description,
            'is_percentage' => $this->is_percentage ? 1 : 0,
            'added_by' => Auth::id(),
        ];

        if ($variable) {
            // The product row mirrors its cheapest available variation so shop sorting,
            // flash-sale lists and stock filters keep working.
            $rows = collect($this->variants);
            $pool = $rows->where('is_stock', true)->isNotEmpty() ? $rows->where('is_stock', true) : $rows;
            $cheapest = $pool->sortBy(fn($r) => (float) $r['sale_price'])->first();
            $sale = (int) $cheapest['sale_price'];
            $actual = (int) ($cheapest['actual_price'] ?: 0);

            $data += [
                'sale_price' => $sale,
                'actual_price' => $actual ?: null,
                'off' => ($actual && $actual > $sale) ? (int) round(($actual - $sale) / $actual * 100) : null,
                'point' => (int) ($cheapest['point'] ?: 0),
                'quantity' => (string) $rows->where('is_stock', true)->sum(fn($r) => (int) $r['quantity']),
                'is_stock' => $rows->where('is_stock', true)->isNotEmpty() ? 1 : 0,
            ];
        } else {
            $data += [
                'quantity' => (string) (int) $this->quantity,
                'sale_price' => $this->sale_price,
                'actual_price' => $this->actual_price,
                'off' => $this->off,
                'point' => $this->point,
                'is_stock' => ($this->is_stock && (int) $this->quantity > 0) ? 1 : 0,
            ];
        }

        if ($this->image) {
            if ($this->oldImage) {
                $oldPath = public_path('upload/images/' . $this->oldImage);
                if (File::exists($oldPath)) { File::delete($oldPath); }
            }
            $filename = time() . '.' . $this->image->getClientOriginalExtension();
            $this->image->storeAs('upload/images', $filename, 'public_uploads');
            $data['image'] = $filename;
        }

        DB::transaction(function () use ($data, $variable) {
            $product = $this->isEditMode ? Product::findOrFail($this->productId) : new Product();
            $product->fill($data)->save();
            $product->categories()->sync($this->selectedCategories);

            if ($variable) {
                $this->saveVariants($product);
            } else {
                $this->purgeVariants($product, []);
            }
        });

        session()->flash('success', 'Product saved successfully.');
        return redirect()->route('admin.products.index');
    }

    private function saveVariants(Product $product): void
    {
        $keepIds = [];

        foreach ($this->variants as $i => $row) {
            $variant = !empty($row['id'])
                ? ProductVariant::where('product_id', $product->id)->find($row['id'])
                : null;
            $variant = $variant ?: new ProductVariant(['product_id' => $product->id]);

            $payload = [
                'sku' => $row['sku'] ?: null,
                'sale_price' => (int) $row['sale_price'],
                'actual_price' => $row['actual_price'] !== '' && $row['actual_price'] !== null ? (int) $row['actual_price'] : null,
                'quantity' => (int) $row['quantity'],
                'is_stock' => !empty($row['is_stock']),
                'point' => (int) ($row['point'] ?: 0),
            ];

            if (!empty($this->variantImages[$i])) {
                if ($variant->image) {
                    $old = public_path('upload/images/' . $variant->image);
                    if (File::exists($old)) { File::delete($old); }
                }
                $file = $this->variantImages[$i];
                $filename = time() . '-v' . $i . '-' . Str::random(4) . '.' . $file->getClientOriginalExtension();
                $file->storeAs('upload/images', $filename, 'public_uploads');
                $payload['image'] = $filename;
            }

            $variant->fill($payload)->save();
            $variant->values()->sync($row['value_ids']);
            $keepIds[] = $variant->id;
        }

        $this->purgeVariants($product, $keepIds);
    }

    /** Remove variations that are no longer part of the product (and any cart rows pointing at them). */
    private function purgeVariants(Product $product, array $keepIds): void
    {
        $gone = ProductVariant::where('product_id', $product->id)->whereNotIn('id', $keepIds)->get();
        foreach ($gone as $v) {
            if ($v->image) {
                $path = public_path('upload/images/' . $v->image);
                if (File::exists($path)) { File::delete($path); }
            }
            \App\Models\Cart::where('variant_id', $v->id)->delete();
            $v->delete();
        }
    }

    public function render()
    {
        $set = $this->attribute_set_id
            ? AttributeSet::with('attributes.values')->find($this->attribute_set_id)
            : null;

        return view('livewire.backend.product.manage', [
            'categories' => Category::with('sub.sub')->where('p_id', 0)->get(),
            'attributeSets' => AttributeSet::orderBy('name')->get(),
            'set' => $set,
        ]);
    }
}
