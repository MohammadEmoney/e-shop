<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'fa' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>فروشگاه ۳بعدی | {{ config('app.name', 'فروشگاه') }}</title>
    <meta name="description" content="فروشگاه تعاملی سه‌بعدی لباس کودک">
    @vite(['resources/css/app.css', 'resources/js/landing-3d.js'])
    @livewireStyles
</head>
<body class="bg-[#FFF8F0] m-0 overflow-x-hidden">
    {{ $slot }}
    @livewireScripts
</body>
</html>
