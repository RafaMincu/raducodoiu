<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="icon" type="image/svg+xml" href="{{ asset('imagini/logo_rc.svg') }}">
  @php
    $isHomePage = request()->routeIs('home');
    $pageTitle = match (true) {
      $isHomePage => 'Antrenor personal la 18GYM, Cluj-Napoca | Radu Codoiu',
      request()->routeIs('legal.privacy') => 'Politica de confidențialitate | RaduCodoiu.ro',
      request()->routeIs('legal.terms') => 'Termeni de utilizare | RaduCodoiu.ro',
      request()->routeIs('legal.cookies') => 'Politica de cookies | RaduCodoiu.ro',
      default => 'RaduCodoiu.ro - ' . (auth()->user()?->name ?? 'Cont'),
    };
    $siteUrl = 'https://raducodoiu.ro/';
    $homeTitle = 'Antrenor personal la 18GYM, Cluj-Napoca | Radu Codoiu';
    $homeDescription = 'Antrenor personal la 18GYM în Cluj-Napoca. Antrenor și nutriționist acreditat, cu sesiune de probă gratuită de 60 de minute.';
    $homeImage = $siteUrl . 'imagini/hero-banner-raducodoiu.jpeg';
    $personImage = $siteUrl . 'imagini/radu_gluga.jpeg';
  @endphp
  <title>{{ $pageTitle }}</title>
  @if ($isHomePage)
    <meta name="description" content="{{ $homeDescription }}">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <link rel="canonical" href="{{ $siteUrl }}">
    <meta name="theme-color" content="#0B0B0D">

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
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;800&family=Oswald:wght@600;700&display=swap&subset=latin-ext" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @stack('styles')
  <style>
    .audio-seek {
      appearance: none;
      height: 4px;
      border-radius: 9999px;
      background: linear-gradient(to right, #FF5A1F 0%, #FF5A1F var(--audio-progress, 0%), rgba(255, 255, 255, 0.22) var(--audio-progress, 0%), rgba(255, 255, 255, 0.22) 100%);
      cursor: pointer;
    }

    .audio-seek:disabled { cursor: not-allowed; opacity: 0.5; }
    .audio-seek::-webkit-slider-thumb { appearance: none; width: 10px; height: 10px; border: 0; border-radius: 50%; background: #FF5A1F; }
    .audio-seek::-moz-range-thumb { width: 10px; height: 10px; border: 0; border-radius: 50%; background: #FF5A1F; }

    input:-webkit-autofill, input:-webkit-autofill:hover, input:-webkit-autofill:focus, input:-webkit-autofill:active, textarea:-webkit-autofill { -webkit-box-shadow: 0 0 0 30px #141418 inset !important; -webkit-text-fill-color: #ffffff !important; transition: background-color 5000s ease-in-out 0s; }
  </style>
</head>
<body class="fitness-theme bg-gray-950 text-gray-100 min-h-screen flex flex-col">
  @include('partials.header')
  <main class="flex-1 {{ request()->routeIs('home') ? '' : 'pt-28 md:pt-30' }}">
    {{ $slot }}
  </main>
  @include('partials.footer')
  @stack('scripts')
</body>
</html>
