<x-layouts.storefront :title="$post->title">
    <section class="py-5">
        <div class="container" style="max-width:760px">
            <nav class="small mb-3"><a href="{{ route('blog.index') }}" class="text-decoration-none text-[#706f6c]">مقالات</a> / {{ $post->title }}</nav>
            <h1 class="fs-3 fw-bold mb-2">{{ $post->title }}</h1>
            <p class="text-[#706f6c] small mb-4">{{ $post->published_at?->format('Y/m/d') }}</p>
            <div>{!! $post->content !!}</div>
        </div>
    </section>
</x-layouts.storefront>
