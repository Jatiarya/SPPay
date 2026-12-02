@props(['title'])
@php
    $namaSekolah = \App\Models\Pengaturan::namaSekolah();
    $faviconSekolah = \App\Models\Pengaturan::faviconUrl();
@endphp
<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50 dark:bg-gray-900">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · {{ $namaSekolah }}</title>
    <link rel="icon" href="{{ $faviconSekolah }}">
    <link rel="apple-touch-icon" href="{{ $faviconSekolah }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
    <script>
        (function() {
            const isDark = localStorage.getItem('theme') === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.setAttribute('data-color-scheme', isDark ? 'dark' : 'light');
        })();
    </script>
</head>

<body class="min-h-screen bg-gray-50 text-gray-800 antialiased dark:bg-gray-900 dark:text-white/90">
    {{ $slot }}
</body>

</html>
