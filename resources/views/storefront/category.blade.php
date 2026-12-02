<x-layouts.storefront :title="$category->name">
    <section class="py-5">
        <div class="container">
            <h1 class="fs-3 fw-bold mb-4">{{ $category->name }}</h1>
            <div class="row g-3">
                @forelse ($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        <x-storefront.product-card :product="$product" />
                    </div>
                @empty
                    <div class="col-12"><p class="text-[#706f6c]">محصولی یافت نشد.</p></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </section>
</x-layouts.storefront>
