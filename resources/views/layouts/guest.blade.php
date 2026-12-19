<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ 'RaduCodoiu.ro'}} - Autentificare</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <script src="{{ asset('js/hero-quiz.js') }}?v={{ filemtime(public_path('js/hero-quiz.js')) }}" defer></script>
  <script src="{{ asset('js/fitness-quiz.js') }}?v={{ filemtime(public_path('js/fitness-quiz.js')) }}" defer></script>
  <script src="{{ asset('js/audio.js') }}" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;600;900&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; }
    .playfair { font-family: 'Playfair Display', serif; }

    input:-webkit-autofill, input:-webkit-autofill:hover, input:-webkit-autofill:focus, input:-webkit-autofill:active, textarea:-webkit-autofill { -webkit-box-shadow: 0 0 0 30px #1f2937 inset !important; -webkit-text-fill-color: #ffffff !important; transition: background-color 5000s ease-in-out 0s; }
  </style>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex flex-col">
  @include('partials.permanent-audio')
  @include('partials.header')
  <main class="flex-1 flex items-center justify-center px-6 py-20">
    <div class="w-full max-w-md bg-gray-900/80 backdrop-blur-xl border border-white/10 rounded-3xl p-8 md:p-10 shadow-2xl shadow-black/30">
      {{ $slot }}
    </div>
  </main>
  @include('partials.footer')
</body>
</html>
