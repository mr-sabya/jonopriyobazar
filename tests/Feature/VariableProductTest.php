<?php

namespace Tests\Feature;

use App\Livewire\Backend\Product\Manage;
use App\Livewire\Frontend\Components\QuickView;
use App\Models\Attribute;
use App\Models\AttributeSet;
use App\Models\AttributeValue;
use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Tests\TestCase;

class VariableProductTest extends TestCase
{
    use RefreshDatabase;

    private function variableProduct(): array
    {
        $attr = Attribute::create(['name' => 'Size', 'slug' => 'size']);
        $one = AttributeValue::create(['attribute_id' => $attr->id, 'value' => '1 Liter']);
        $two = AttributeValue::create(['attribute_id' => $attr->id, 'value' => '2 Liter']);

        $product = Product::forceCreate([
            'name' => '7 Up', 'slug' => '7-up', 'type' => 'variable', 'quantity' => '10',
            'sale_price' => 50, 'actual_price' => 55, 'point' => 0, 'image' => 'p.jpg', 'is_stock' => 1, 'added_by' => 1,
        ]);
        $v1 = ProductVariant::create(['product_id' => $product->id, 'sale_price' => 50, 'actual_price' => 55, 'quantity' => 5, 'is_stock' => true]);
        $v1->values()->sync([$one->id]);
        $v2 = ProductVariant::create(['product_id' => $product->id, 'sale_price' => 90, 'actual_price' => 100, 'quantity' => 2, 'is_stock' => true]);
        $v2->values()->sync([$two->id]);

        return [$product, $v1, $v2];
    }

    private function customer(): User
    {
        return User::forceCreate([
            'name' => 'C', 'username' => 'c1', 'phone' => '01700000001', 'affiliate_code' => 'AFF1',
            'password' => bcrypt('x'), 'status' => 1, 'wallet_balance' => 0, 'ref_balance' => 0, 'point' => 0,
        ]);
    }

    public function test_variation_label_and_cart_uses_variation_price_and_stock(): void
    {
        [$product, $v1, $v2] = $this->variableProduct();
        $this->assertSame('2 Liter', $v2->fresh()->label);

        Auth::login($this->customer());

        // a variation must be chosen
        $this->assertFalse(Cart::add($product->id, 1));
        // price comes from the variation, not the product row
        $line = Cart::add($product->id, 1, $v2->id);
        $this->assertSame(90, (int) $line->price);
        // different variation = different cart line
        Cart::add($product->id, 1, $v1->id);
        $this->assertSame(2, Cart::where("user_id", Auth::id())->count());
        // per-variation stock limit (v2 has 2)
        $this->assertNotSame('out_of_stock', Cart::add($product->id, 1, $v2->id));
        $this->assertSame('out_of_stock', Cart::add($product->id, 1, $v2->id));
        // out-of-stock variation is refused
        $v1->update(['is_stock' => false]);
        $this->assertSame('out_of_stock', Cart::add($product->id, 1, $v1->id));
    }

    public function test_variation_stock_goes_down_sells_out_and_comes_back(): void
    {
        [$product, $v1, $v2] = $this->variableProduct();   // v1 has 5, v2 has 2

        $v2->reduceStock(2);
        $this->assertFalse($v2->fresh()->is_stock, 'sold out variation is switched off');
        $this->assertTrue($product->fresh()->is_stock, 'product stays in stock while another variation has stock');
        $this->assertSame(5, (int) $product->fresh()->getRawOriginal('quantity'));

        $v1->reduceStock(5);
        $this->assertFalse($product->fresh()->is_stock, 'every variation sold out -> product out of stock');

        $v2->restoreStock(2);
        $this->assertTrue($product->fresh()->is_stock);
        $this->assertSame(2, (int) $product->fresh()->getRawOriginal('quantity'));

        $this->expectException(\Exception::class);
        $v2->reduceStock(3);
    }

    public function test_quick_view_selects_first_in_stock_variation(): void
    {
        [$product, $v1, $v2] = $this->variableProduct();
        $v1->update(['is_stock' => false]);

        Livewire::test(QuickView::class)
            ->call('loadProduct', $product->id)
            ->assertSet('variantId', $v2->id)
            ->assertSee('2 Liter');
    }

    public function test_admin_can_generate_and_save_variations(): void
    {
        $attr = Attribute::create(['name' => 'Size', 'slug' => 'size']);
        $a = AttributeValue::create(['attribute_id' => $attr->id, 'value' => '1 kg']);
        $b = AttributeValue::create(['attribute_id' => $attr->id, 'value' => '2 kg']);
        $set = AttributeSet::create(['name' => 'By weight']);
        $set->attributes()->sync([$attr->id]);

        // The rich-text editor is a third-party component; a stub keeps this test focused.
        Livewire::component('quill-text-editor', QuillStub::class);

        $c = Livewire::test(Manage::class)
            ->set('type', 'variable')
            ->set('attribute_set_id', $set->id)
            ->set('selectedValues', [$attr->id => [$a->id, $b->id]])
            ->call('generateVariants');

        $this->assertCount(2, $c->get('variants'));

        $rows = $c->get('variants');
        $rows[0]['sale_price'] = 60;
        $rows[0]['quantity'] = 10;
        $rows[1]['sale_price'] = 110;
        $rows[1]['actual_price'] = 120;
        $rows[1]['quantity'] = 0;
        $rows[1]['is_stock'] = false;

        // call the persistence step directly (the form's file upload is covered in the browser)
        $product = Product::forceCreate([
            'name' => 'Rice', 'slug' => 'rice', 'type' => 'variable', 'attribute_set_id' => $set->id, 'quantity' => '0',
            'sale_price' => 0, 'point' => 0, 'image' => 'p.jpg', 'is_stock' => 1, 'added_by' => 1,
        ]);
        $m = app(Manage::class);
        $m->variants = $rows;
        (new \ReflectionMethod($m, 'saveVariants'))->invoke($m, $product);

        $this->assertSame(2, $product->variants()->count());
        $this->assertSame(['1 kg', '2 kg'], $product->variants()->get()->map->label->all());

        // removing a variation drops it (and its carts)
        $m->variants = [$rows[0] + []];
        $m->variants[0]['id'] = $product->variants()->first()->id;
        (new \ReflectionMethod($m, 'saveVariants'))->invoke($m, $product->fresh());
        $this->assertSame(1, $product->variants()->count());
    }
}

class QuillStub extends \Livewire\Component
{
    public function render()
    {
        return '<div></div>';
    }
}
