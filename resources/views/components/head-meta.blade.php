@props(['title' => null])

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? config('brand.name', 'The Zad') }}</title>
<link rel="icon" href="{{ asset(config('brand.favicons.ico')) }}" sizes="32x32">
<link rel="icon" href="{{ asset(config('brand.favicons.svg')) }}" type="image/svg+xml">
<link rel="apple-touch-icon" href="{{ asset(config('brand.favicons.apple')) }}">
<link rel="manifest" href="{{ asset(config('brand.favicons.manifest')) }}">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<script src="{{ asset('js/app.js') }}" defer></script>
