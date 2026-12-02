@props(['title' => null, 'meta_description' => null])

@include('layouts.storefront', [
    'slot' => $slot,
    'title' => $title,
    'meta_description' => $meta_description,
])