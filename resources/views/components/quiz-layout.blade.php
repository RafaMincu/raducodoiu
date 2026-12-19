<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0B0B0D">
    <title>Evaluare personalizată | RaduCodoiu.ro</title>
    <meta name="description" content="Răspunde la 10 întrebări și descoperă o direcție potrivită obiectivului tău de antrenament.">
    <link rel="icon" type="image/svg+xml" href="{{ asset('imagini/logo_rc.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&family=Oswald:wght@600;700&display=swap&subset=latin-ext" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('js/hero-quiz.js') }}?v={{ filemtime(public_path('js/hero-quiz.js')) }}" defer></script>
    <script src="{{ asset('js/fitness-quiz.js') }}?v={{ filemtime(public_path('js/fitness-quiz.js')) }}" defer></script>
    <script src="{{ asset('js/audio.js') }}" defer></script>
</head>
<body class="fitness-theme quiz-page bg-gray-950 text-gray-100 min-h-screen flex flex-col">
    @include('partials.permanent-audio')
    @include('partials.header')
    {{ $slot }}
    @stack('scripts')
</body>
</html>
