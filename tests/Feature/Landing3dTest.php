<?php

use App\Livewire\Landing3d;
use App\Models\Product;

it('exposes featured products on the 3d landing page', function () {
    Product::factory()->count(6)->create(['is_active' => true, 'is_featured' => true]);

    $component = Livewire::test(Landing3d::class);
    $component->assertOk()->assertViewHas('products');

    expect($component->get('products'))->toHaveCount(6);
});

it('selects a product via the livewire component', function () {
    $product = Product::factory()->create(['is_active' => true, 'is_featured' => true]);

    Livewire::test(Landing3d::class)
        ->call('selectProduct', $product->id)
        ->assertSet('selectedProductId', $product->id);
});
