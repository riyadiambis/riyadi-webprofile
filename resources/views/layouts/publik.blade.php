@php($bagian ??= null)
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @unless (Illuminate\Support\Facades\Vite::isRunningHot())
        <meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; frame-src https://www.youtube-nocookie.com; object-src 'none'; base-uri 'none'; form-action 'none'">
    @endunless
    <meta name="referrer" content="strict-origin-when-cross-origin">
    <title>{{ $judul }}</title>
    <meta name="description" content="{{ $deskripsi }}">
    <meta name="theme-color" content="#1b1943">
    @if ($kanonik ?? null)
        <link rel="canonical" href="{{ $kanonik }}">
        <meta property="og:url" content="{{ $kanonik }}">
    @else
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:type" content="{{ $jenis ?? 'website' }}">
    <meta property="og:locale" content="id_ID">
    <meta property="og:title" content="{{ $judul }}">
    <meta property="og:description" content="{{ $deskripsi }}">
    <meta property="og:image" content="{{ $ogGambar ?? asset('og.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" href="{{ asset('ikon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ Vite::asset('resources/fonts/plus-jakarta-sans.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ Vite::asset('resources/fonts/dela-gothic-one.woff2') }}" as="font" type="font/woff2" crossorigin>
    @stack('kepala')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="lompat" href="#isi">Langsung ke isi</a>
    @yield('atas')
    <main id="isi" tabindex="-1">
        @yield('isi')
    </main>
    @include('partials.kaki')
    @include('partials.menu-cepat')
    @yield('akhir')
</body>
</html>
