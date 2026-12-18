<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    {{-- Lets the reveal CSS run only when JS is available (template layout.tsx). --}}
    <script>document.documentElement.classList.add('js')</script>

    {{-- SEO --}}
    <title>{{ $title ?? config('app.name', 'فروشگاه') }}</title>
    <meta name="description" content="{{ $meta_description ?? 'فروشگاه آنلاین لباس کودک' }}">
    <meta name="keywords" content="{{ $meta_keywords ?? 'لباس کودک، فروشگاه آنلاین' }}">
    <meta property="og:title" content="{{ $title ?? config('app.name', 'فروشگاه') }}">
    <meta property="og:description" content="{{ $meta_description ?? 'فروشگاه آنلاین لباس کودک' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    {{-- Styles: Bootstrap RTL, app bundle, Furniro template theme (public/front/css) --}}
    <link href="{{ asset('libs/bootstrap/css/bootstrap.rtl.min.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css'])
    <link href="{{ asset('front/css/storefront.css') }}" rel="stylesheet">
    @livewireStyles
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100 bg-white">

    <a href="#main" class="visually-hidden-focusable">پرش به محتوای اصلی</a>

    @include('storefront.partials.header')

    <main id="main" class="flex-grow-1">
        {{ $slot }}
    </main>

    @include('storefront.partials.footer')

    {{-- Sticky bottom navigation (mobile only) --}}
    <x-mobile-bottom-nav />

    {{-- Scripts --}}
    <script src="{{ asset('libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('front/js/storefront.js') }}"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>
