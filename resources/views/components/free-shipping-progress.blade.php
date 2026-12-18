@props(['subtotal' => 0, 'threshold' => 0])

@php
    $threshold = (int) $threshold;
    $subtotal = max(0, (int) $subtotal);
@endphp

{{-- Hidden entirely when free shipping is disabled (threshold <= 0) or items are missing. --}}
@if ($threshold > 0)
    @php
        $percent = (int) round(min(100, ($subtotal / $threshold) * 100));
        $unlocked = $subtotal >= $threshold;
        $remaining = max(0, $threshold - $subtotal);
    @endphp

    <div class="fur-free-shipping d-md-none" aria-label="وضعیت ارسال رایگان">
        <div class="fur-free-shipping-head">
            <span class="fur-free-shipping-gift">
                {{-- Gift box icon --}}
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 12v9a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9"/><path d="M2 7h20v5H2z"/><path d="M12 7v14"/><path d="M12 7s-3.5-3.5-6-1.5C4 8 6 9 12 7z"/><path d="M12 7s3.5-3.5 6-1.5c2 2 0 3-6 1.5z"/></svg>
            </span>
            <p class="fur-free-shipping-text">
                <span class="d-block fw-semibold">ارسال رایگان</span>
                <span class="d-block">سفارش بالای {{ number_format($threshold) }} تومان</span>
            </p>
        </div>

        @if ($unlocked)
            <div class="fur-free-shipping-unlocked">
                <span class="fur-free-shipping-check">✓</span>
                🎉 ارسال رایگان فعال شد
            </div>
            <div class="fur-free-shipping-track fur-free-shipping-track--full">
                <span class="fur-free-shipping-fill" style="width: 100%"></span>
            </div>
        @else
            <div class="fur-free-shipping-track">
                <span class="fur-free-shipping-fill" style="width: {{ $percent }}%"></span>
            </div>
            @if ($subtotal > 0)
                <p class="fur-free-shipping-note">فقط {{ number_format($remaining) }} تومان تا ارسال رایگان</p>
            @endif
        @endif
    </div>
@endif
