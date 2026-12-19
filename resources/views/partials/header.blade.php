@php($homeUrl = route('home'))

<header class="site-header">
    <div class="site-header__inner">
        <div class="site-header__brand-block">
            <div class="site-header__brand-row">
                <div class="site-header__wordmark">
                    <a href="{{ url('/') }}" class="site-brand" aria-label="RaduCodoiu - pagina principală">
                        <img src="{{ asset('imagini/logo_rc.svg') }}" width="30" height="27" alt="" aria-hidden="true">
                        <span class="site-brand__name">Radu<span>Codoiu</span></span>
                    </a>
                    @if (request()->routeIs('home'))
                        <input id="background-audio-seek" class="audio-seek site-header__audio-seek" type="range"
                            min="0" max="0" value="0" step="0.1" aria-label="Poziția melodiei"
                            aria-controls="background-audio" disabled>
                    @endif
                </div>
                @if (request()->routeIs('home'))
                    <div class="site-header__audio" role="group" aria-label="Player audio">
                        <button id="background-audio-toggle" type="button" aria-controls="background-audio"
                            aria-pressed="false" aria-label="Redă melodia" class="site-header__audio-toggle">
                            <svg id="background-audio-play-icon" class="h-4 w-4" viewBox="0 0 24 24"
                                fill="currentColor" aria-hidden="true">
                                <path d="M8 5.5a1 1 0 0 1 1.5-.86l10 6a1 1 0 0 1 0 1.72l-10 6A1 1 0 0 1 8 17.5v-12Z" />
                            </svg>
                            <svg id="background-audio-pause-icon" class="hidden h-4 w-4" viewBox="0 0 24 24"
                                fill="currentColor" aria-hidden="true">
                                <path d="M7 5a2 2 0 0 1 2 2v10a2 2 0 1 1-4 0V7a2 2 0 0 1 2-2Zm10 0a2 2 0 0 1 2 2v10a2 2 0 1 1-4 0V7a2 2 0 0 1 2-2Z" />
                            </svg>
                        </button>
                    </div>
                @endif
            </div>
            @if (request()->routeIs('home'))
                <audio id="background-audio" src="{{ asset('audio/intro_incepe-acum.mp3') }}" preload="metadata"
                    crossorigin="anonymous"></audio>
                <span id="background-audio-status" class="sr-only" role="status" aria-live="polite"></span>
            @endif
        </div>

        <nav class="site-nav site-nav--desktop" aria-label="Navigare principală">
            <a href="{{ request()->routeIs('home') ? '#despre' : $homeUrl . '#despre' }}">Lucrează cu mine</a>
            <a href="{{ request()->routeIs('home') ? '#testimoniale' : $homeUrl . '#testimoniale' }}">Rezultate</a>
            <a href="{{ request()->routeIs('home') ? '#planuri' : $homeUrl . '#planuri' }}">Planuri</a>
            <a href="{{ request()->routeIs('home') ? '#galerie-radu' : $homeUrl . '#galerie-radu' }}">Galerie Radu</a>
            <a href="{{ request()->routeIs('home') ? '#contact' : $homeUrl . '#contact' }}">Contactează-mă</a>
        </nav>

        <div class="site-header__actions">
            <a href="{{ route('quiz') }}" class="site-header__cta">
                Evaluare
            </a>
            @auth
                <div class="site-header__account site-header__account--desktop">
                    <a class="site-header__account-name" href="{{ route('dashboard') }}" title="Deschide dashboardul">
                        {{ auth()->user()->name }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="site-header__logout" type="submit">Ieșire</button>
                    </form>
                </div>
            @endauth
        </div>

        <details class="site-mobile-nav">
            <summary aria-label="Deschide meniul">
                <svg viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor"
                    stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </summary>
            <div class="site-mobile-nav__panel">
                <nav class="site-mobile-nav__links" aria-label="Navigare mobilă">
                    <a href="{{ request()->routeIs('home') ? '#despre' : $homeUrl . '#despre' }}">Lucrează cu mine</a>
                    <a href="{{ request()->routeIs('home') ? '#testimoniale' : $homeUrl . '#testimoniale' }}">Rezultate</a>
                    <a href="{{ request()->routeIs('home') ? '#planuri' : $homeUrl . '#planuri' }}">Planuri</a>
                    <a href="{{ request()->routeIs('home') ? '#galerie-radu' : $homeUrl . '#galerie-radu' }}">Galerie Radu</a>
                    <a href="{{ request()->routeIs('home') ? '#contact' : $homeUrl . '#contact' }}">Contactează-mă</a>
                </nav>
                <a href="{{ route('quiz') }}" class="site-mobile-nav__cta">Evaluare</a>
                @auth
                    <div class="site-mobile-nav__account">
                        <div>
                            <span class="site-mobile-nav__account-label">Conectat ca</span>
                            <a class="site-mobile-nav__account-name" href="{{ route('dashboard') }}">
                                {{ auth()->user()->name }}
                            </a>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="site-mobile-nav__logout" type="submit">Ieșire din cont</button>
                        </form>
                    </div>
                @endauth
            </div>
        </details>
    </div>
</header>
