<x-layouts.storefront :title="$title ?? 'مقالات'">
    <section class="py-5">
        <div class="container">
            <h1 class="fs-3 fw-bold mb-4">مقالات</h1>
            <div class="row g-3">
                @forelse ($posts as $post)
                    <div class="col-md-4">
                        <article class="card border rounded-3 h-100">
                            <div class="card-body">
                                <h2 class="fs-5 fw-semibold">
                                    <a href="{{ route('blog.show', $post) }}" class="text-dark text-decoration-none">{{ $post->title }}</a>
                                </h2>
                                <p class="text-[#706f6c] small">{{ $post->excerpt }}</p>
                                <a href="{{ route('blog.show', $post) }}" class="text-primary text-decoration-none small">ادامه مطلب</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12"><p class="text-[#706f6c]">مقاله‌ای یافت نشد.</p></div>
                @endforelse
            </div>
            <div class="mt-4">{{ $posts->links() }}</div>
        </div>
    </section>
</x-layouts.storefront>
