<?php

use App\Models\Product;
use Illuminate\Http\UploadedFile;

it('shows the main image first followed by the gallery images with thumbnails', function () {
    $product = Product::factory()->create(['image' => '/storage/legacy.jpg']);

    $mainImage = $product->addMedia(UploadedFile::fake()->image('main.jpg')->getRealPath())
        ->toMediaCollection('main_image');
    $galleryImage = $product->addMedia(UploadedFile::fake()->image('gallery.jpg')->getRealPath())
        ->toMediaCollection('images');

    $response = $this->get(route('products.show', $product->slug));

    $response->assertOk();
    $response->assertSeeInOrder([
        'src="'.$mainImage->getUrl().'"',
        'data-src="'.$mainImage->getUrl().'"',
        'data-src="'.$galleryImage->getUrl().'"',
    ], false);

    expect(substr_count($response->getContent(), 'data-gallery-thumb'))->toBe(3);
});

it('falls back to the placeholder when the product has no images', function () {
    $product = Product::factory()->create();

    $this->get(route('products.show', $product->slug))
        ->assertOk()
        ->assertSee('src="/storage/placeholder.jpg"', false)
        ->assertDontSee('data-gallery-thumb', false);
});
