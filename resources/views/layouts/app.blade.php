<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/svg+xml" href="{{ asset('imagini/logo_rc.svg') }}">
  @php
    $isHomePage = request()->routeIs('home');
    $siteUrl = 'https://raducodoiu.ro/';
    $homeTitle = 'Antrenor personal la 18GYM, Cluj-Napoca | Radu Codoiu';
    $homeDescription = 'Antrenor personal la 18GYM în Cluj-Napoca. Antrenor și nutriționist acreditat, cu sesiune de probă gratuită de 60 de minute.';
    $homeImage = $siteUrl . 'imagini/hero-banner-raducodoiu.jpeg';
    $personImage = $siteUrl . 'imagini/radu_gluga.jpeg';
  @endphp
  <title>{{ $isHomePage ? $homeTitle : 'RaduCodoiu.ro - ' . (auth()->user()?->name ?? 'Cont') }}</title>
  @if ($isHomePage)
    <meta name="description" content="{{ $homeDescription }}">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <link rel="canonical" href="{{ $siteUrl }}">
    <meta name="theme-color" content="#030712">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="ro_RO">
    <meta property="og:site_name" content="RaduCodoiu.ro">
    <meta property="og:url" content="{{ $siteUrl }}">
    <meta property="og:title" content="{{ $homeTitle }}">
    <meta property="og:description" content="{{ $homeDescription }}">
    <meta property="og:image" content="{{ $homeImage }}">
    <meta property="og:image:type" content="image/jpeg">
    <meta property="og:image:alt" content="Radu Codoiu, antrenor personal la 18GYM, Cluj-Napoca">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $homeTitle }}">
    <meta name="twitter:description" content="{{ $homeDescription }}">
    <meta name="twitter:image" content="{{ $homeImage }}">
    <meta name="twitter:image:alt" content="Radu Codoiu, antrenor personal la 18GYM, Cluj-Napoca">

    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@graph": [
        {
          "@@type": "WebSite",
          "@@id": "{{ $siteUrl }}#website",
          "url": "{{ $siteUrl }}",
          "name": "RaduCodoiu.ro",
          "inLanguage": "ro-RO",
          "publisher": {
            "@@id": "{{ $siteUrl }}#radu-codoiu"
          }
        },
        {
          "@@type": "WebPage",
          "@@id": "{{ $siteUrl }}#webpage",
          "url": "{{ $siteUrl }}",
          "name": "{{ $homeTitle }}",
          "description": "{{ $homeDescription }}",
          "inLanguage": "ro-RO",
          "isPartOf": {
            "@@id": "{{ $siteUrl }}#website"
          },
          "about": {
            "@@id": "{{ $siteUrl }}#radu-codoiu"
          }
        },
        {
          "@@type": "Person",
          "@@id": "{{ $siteUrl }}#radu-codoiu",
          "name": "Radu Codoiu",
          "url": "{{ $siteUrl }}",
          "image": "{{ $personImage }}",
          "jobTitle": "Antrenor personal",
          "description": "Sportiv de performanță, antrenor acreditat, nutriționist acreditat și preparator sportiv.",
          "sameAs": [
            "https://www.instagram.com/codoiu",
            "https://www.facebook.com/radu.codoiu"
          ],
          "knowsAbout": [
            "Antrenament de forță",
            "Nutriție",
            "Pregătire sportivă"
          ]
        }
      ]
    }
    </script>
  @endif
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;600;900&family=Playfair+Display:ital,wght@1,700&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
  <style>
    body { font-family: 'Inter', system-ui, sans-serif; }
    .playfair { font-family: 'Playfair Display', serif; }

    .audio-seek {
      appearance: none;
      height: 4px;
      border-radius: 9999px;
      background: linear-gradient(to right, #f97316 0%, #f97316 var(--audio-progress, 0%), rgba(255, 255, 255, 0.22) var(--audio-progress, 0%), rgba(255, 255, 255, 0.22) 100%);
      cursor: pointer;
    }

    .audio-seek:disabled { cursor: not-allowed; opacity: 0.5; }
    .audio-seek::-webkit-slider-thumb { appearance: none; width: 10px; height: 10px; border: 0; border-radius: 50%; background: #f97316; }
    .audio-seek::-moz-range-thumb { width: 10px; height: 10px; border: 0; border-radius: 50%; background: #f97316; }

    input:-webkit-autofill, input:-webkit-autofill:hover, input:-webkit-autofill:focus, input:-webkit-autofill:active, textarea:-webkit-autofill { -webkit-box-shadow: 0 0 0 30px #1f2937 inset !important; -webkit-text-fill-color: #ffffff !important; transition: background-color 5000s ease-in-out 0s; }
  </style>
</head>
<body class="bg-gray-950 text-gray-100 min-h-screen flex flex-col">
  @include('partials.header')
  <main class="flex-1 pt-28 md:pt-30">
    {{ $slot }}
  </main>
  @include('partials.footer')
  @stack('scripts')
</body>
</html>
