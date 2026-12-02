<?php

use App\Models\Blog;
use App\Models\Category;
use App\Models\Product;

it('renders the homepage', function () {
    $this->get(route('home'))->assertOk();
});

it('renders the shop, search and about pages', function () {
    Product::factory()->count(5)->create();

    $this->get(route('shop.index'))->assertOk();
    $this->get(route('search', ['q' => 'test']))->assertOk();
    $this->get(route('about'))->assertOk();
});

it('renders the product and category pages', function () {
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id, 'is_active' => true]);

    $this->get(route('products.show', $product))->assertOk();
    $this->get(route('category.show', $category))->assertOk();
});

it('renders the blog listing and single post', function () {
    $post = Blog::factory()->create(['is_published' => true]);

    $this->get(route('blog.index'))->assertOk();
    $this->get(route('blog.show', $post))->assertOk();
});