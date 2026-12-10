@php
    $pageTitle = trim($__env->yieldContent('title'));
    $pageDescription = trim($__env->yieldContent('description')) ?: setting('store_mission');
    $ogImage = trim($__env->yieldContent('og_image'));
@endphp
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $pageTitle ? $pageTitle.' | '.setting('store_name') : setting('store_name').' - '.setting('store_tagline') }}</title>
<meta name="description" content="{{ $pageDescription }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ setting('store_name') }}">
<meta property="og:title" content="{{ $pageTitle ?: setting('store_name') }}">
<meta property="og:description" content="{{ $pageDescription }}">
@if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
<meta name="theme-color" content="{{ setting('color_primary') }}">
<link rel="icon" href="{{ \App\Support\Media::url(setting('logo')) ?? asset('favicon.svg') }}">
@fonts
<style>
    :root {
        --brand: {{ setting('color_primary') }};
        --on-brand: {{ contrast_text(setting('color_primary')) }};
        --accent: {{ setting('color_secondary') }};
        --on-accent: {{ contrast_text(setting('color_secondary')) }};
    }
</style>
@vite(['resources/css/app.css', 'resources/js/app.js'])
