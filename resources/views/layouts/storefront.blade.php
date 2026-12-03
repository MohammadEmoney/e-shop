<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- SEO --}}
    <title>{{ $title ?? config('app.name', 'فروشگاه') }}</title>
    <meta name="description" content="{{ $meta_description ?? 'فروشگاه آنلاین لباس کودک' }}">
    <meta name="keywords" content="{{ $meta_keywords ?? 'لباس کودک، فروشگاه آنلاین' }}">
    <meta property="og:title" content="{{ $title ?? config('app.name', 'فروشگاه') }}">
    <meta property="og:description" content="{{ $meta_description ?? 'فروشگاه آنلاین لباس کودک' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">

    {{-- Styles --}}
    <link href="/libs/storefront/vendor.css" rel="stylesheet">
    @vite(['resources/css/app.css'])
    @livewireStyles
    @stack('styles')
</head>
<body class="min-h-screen bg-[#FDFDFC] text-[#1b1b18] flex flex-col">

    @include('storefront.partials.header')

    <main class="flex-1">
        {{ $slot }}
    </main>

    @include('storefront.partials.footer')

    {{-- Scripts --}}
    <script src="/libs/storefront/jquery.min.js"></script>
    <script src="/libs/storefront/plugins.js"></script>
    <script src="/libs/storefront/script.js"></script>
    @livewireScripts
    @stack('scripts')
</body>
</html>