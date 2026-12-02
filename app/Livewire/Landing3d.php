<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.landing3d')]
class Landing3d extends Component
{
    public array $products = [];

    public ?int $selectedProductId = null;

    public function mount(): void
    {
        $this->products = Product::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(8)
            ->get(['id', 'name', 'slug', 'price', 'compare_at_price', 'short_description', 'description', 'image'])
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'price' => $p->price,
                'compare_at_price' => $p->compare_at_price,
                'short_description' => $p->short_description,
                'description' => $p->description,
                'image' => $p->image,
            ])
            ->values()
            ->all();
    }

    public function selectProduct(int $id): void
    {
        $this->selectedProductId = $id;
    }

    public function closePanel(): void
    {
        $this->selectedProductId = null;
    }

    public function addToCart(int $id, CartService $carts): void
    {
        $product = Product::query()->findOrFail($id);
        $carts->add($product, null, 1);
        $this->dispatch('toast', message: 'به سبد خرید اضافه شد.', type: 'success');
    }

    public function render(): string
    {
        return 'livewire.landing-3d';
    }
}
