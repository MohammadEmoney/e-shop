<footer class="mt-auto border-t border-[#e3e3e0] bg-white py-6">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
        <p class="mb-0 text-sm text-[#706f6c]">
            © {{ date('Y') }} {{ config('app.name', 'فروشگاه') }} — کلیه حقوق محفوظ است.
        </p>
        <nav class="d-flex align-items-center gap-3">
            <a href="{{ route('about') }}" class="text-[#706f6c] text-decoration-none">درباره ما</a>
            <a href="{{ route('blog.index') }}" class="text-[#706f6c] text-decoration-none">مقالات</a>
            <a href="{{ route('shop.index') }}" class="text-[#706f6c] text-decoration-none">محصولات</a>
        </nav>
    </div>
</footer>