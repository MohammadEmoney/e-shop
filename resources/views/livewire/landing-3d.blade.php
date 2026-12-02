
<div class="relative">
    {{-- Canvas target (scene.js mounts over it) --}}
    <canvas id="landing-canvas" style="position:fixed;inset:0;z-index:1;pointer-events:none"></canvas>

    {{-- CSS loader --}}
    <div id="landing-loader" class="fixed inset-0 z-[5] flex items-center justify-center bg-[#FFF8F0] transition-opacity duration-500">
        <div class="w-10 h-10 border-4 border-[#CDE7F0] border-t-[#FF9AA2] rounded-full animate-spin"></div>
    </div>

    {{-- Tall scroll track (drives ScrollTrigger) --}}
    <div id="landing-scroll" class="relative z-[2] h-[400vh] pointer-events-none"></div>

    {{-- Selected product detail panel (Tailwind, pastel) --}}
    @if ($selectedProductId && ($product = collect($this->products)->firstWhere('id', $selectedProductId)))
        <div class="fixed bottom-4 inset-x-0 z-[6] px-4">
            <div class="max-w-md mx-auto rounded-2xl bg-[#FFF8F0]/95 backdrop-blur shadow-xl border border-[#CDE7F0] p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-[#1b1b18]">{{ $product['name'] }}</h2>
                        <p class="text-sm text-[#706f6c]">{{ $product['short_description'] }}</p>
                        <div class="mt-2 flex items-center gap-2">
                            <span class="text-xl font-extrabold text-[#FF9AA2]">{{ number_format($product['price']) }} تومان</span>
                            @if ($product['compare_at_price'])
                                <span class="text-sm line-through text-[#706f6c]">{{ number_format($product['compare_at_price']) }}</span>
                            @endif
                        </div>
                    </div>
                    <button wire:click="closePanel" class="text-[#706f6c] hover:text-[#FF9AA2] text-xl leading-none">&times;</button>
                </div>
                <button wire:click="addToCart({{ $product['id'] }})"
                        class="mt-4 w-full rounded-xl bg-[#FF9AA2] hover:bg-[#FF8A94] text-white font-semibold py-3 transition-colors">
                    افزودن به سبد خرید
                </button>
            </div>
        </div>
    @endif
</div>

@script
<script>
    window.__landingProducts = @json($this->products);
    window.dispatchEvent(new Event('landing:data'));
    window.addEventListener('product-selected', (e) => {
        $wire.selectProduct(e.detail.id);
    });
</script>
@endscript
