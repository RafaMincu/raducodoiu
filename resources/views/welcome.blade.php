<x-app-layout>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />
        <link rel="stylesheet" href="{{ asset('css/carusel.css') }}">
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>
        <script src="{{ asset('js/carusel.js') }}"></script>
        <script src="{{ asset('js/audio.js') }}"></script>
        <script src="{{ asset('js/hero-quiz.js') }}" defer></script>
    @endpush

    {{-- ═══════════════ HERO ═══════════════ --}}
    <section id="acasa" class="fitness-hero" data-hero-parallax>
        <div class="fitness-hero__grid">
            <p class="fitness-hero__eyebrow">Antrenor personal în Cluj-Napoca <span aria-hidden="true">·</span> Coaching online</p>
            <h1 class="fitness-hero__title">
                <span>Fă-ți corpul<br>mai puternic</span>
                <span class="fitness-hero__title-accent">și mintea<br>mai clară.</span>
            </h1>

            <div class="fitness-hero__copy">
                <p class="fitness-hero__subtitle">Antrenamente și ghidare personalizate, construite în jurul obiectivelor tale.</p>
                <div class="fitness-hero__cta-row">
                    <a href="{{ route('quiz') }}" class="fitness-hero__cta">
                        Vreau evaluare gratuită <span class="ml-2" aria-hidden="true">→</span>
                    </a>
                    <p class="fitness-hero__cta-note">Răspunde la 10 întrebări scurte și primește o recomandare potrivită obiectivului tău, fără obligații.</p>
                </div>
                <p class="fitness-hero__proof">Peste 100 de clienți antrenați · În sală sau online</p>

            </div>

            <div class="fitness-hero__visual">
                <div class="fitness-hero__glow" aria-hidden="true"></div>
                <picture class="fitness-hero__picture">
                    <source media="(max-width: 767px)" srcset="{{ asset('imagini/radu.webp') }}">
                    <img class="fitness-hero__athlete" src="{{ asset('imagini/radu-hero.webp') }}"
                        alt="Radu Codoiu, sportiv și antrenor personal" fetchpriority="high" decoding="async">
                </picture>
                <div class="fitness-hero__thumb-layer" aria-hidden="true">
                    <img class="fitness-hero__thumb" src="{{ asset('imagini/radu-hero.webp') }}" alt="">
                </div>
                <section class="fitness-hero__quiz flex w-full flex-col justify-self-center md:w-[340px]" data-hero-quiz data-quiz-url="{{ route('quiz') }}" aria-label="Alege obiectivul principal">
                    <div class="fitness-hero__quiz-card relative flex flex-col">
                        <div class="fitness-hero__quiz-top flex items-center justify-between">
                            <img class="fitness-hero__quiz-brand" src="{{ asset('imagini/logo_rc.svg') }}" alt="" aria-hidden="true" width="30" height="30">
                            <span class="fitness-hero__quiz-badge">Evaluare gratuită</span>
                        </div>
                        <div class="fitness-hero__quiz-progress" role="progressbar" aria-label="Progresul evaluării" aria-valuetext="Pasul 1 din 10" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100">
                            <span></span>
                        </div>
                        <p class="fitness-hero__quiz-question" id="hero-quiz-question">Care este obiectivul tău?</p>
                        <div class="fitness-hero__quiz-options" data-hero-quiz-options role="group" aria-labelledby="hero-quiz-question">
                            <button class="fitness-hero__quiz-option" type="button" data-goal="weight_loss" aria-pressed="false">
                                <svg class="fitness-hero__quiz-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                                <span>Slăbire și definire</span><span class="fitness-hero__quiz-check" aria-hidden="true"></span>
                            </button>
                            <button class="fitness-hero__quiz-option" type="button" data-goal="strength" aria-pressed="false">
                                <svg class="fitness-hero__quiz-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 12h-2.48a2 2 0 0 0-1.93 1.46l-2.35 8.36a.25.25 0 0 1-.48 0L9.24 2.18a.25.25 0 0 0-.48 0l-2.35 8.36A2 2 0 0 1 4.49 12H2"/></svg>
                                <span>Forță și energie</span><span class="fitness-hero__quiz-check" aria-hidden="true"></span>
                            </button>
                            <button class="fitness-hero__quiz-option" type="button" data-goal="muscle_gain" aria-pressed="false">
                                <svg class="fitness-hero__quiz-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.596 12.768a2 2 0 1 0 2.829-2.829l-1.768-1.767a2 2 0 0 0 2.828-2.829l-2.828-2.828a2 2 0 0 0-2.829 2.828l-1.767-1.768a2 2 0 1 0-2.829 2.829z"/><path d="m2.5 21.5 1.4-1.4"/><path d="m20.1 3.9 1.4-1.4"/><path d="M5.343 21.485a2 2 0 1 0 2.829-2.828l1.767 1.768a2 2 0 1 0 2.829-2.829l-6.364-6.364a2 2 0 1 0-2.829 2.829l1.768 1.767a2 2 0 0 0-2.828 2.829z"/><path d="m9.6 14.4 4.8-4.8"/></svg>
                                <span>Masă musculară</span><span class="fitness-hero__quiz-check" aria-hidden="true"></span>
                            </button>
                            <button class="fitness-hero__quiz-option" type="button" data-goal="energy" aria-pressed="false">
                                <svg class="fitness-hero__quiz-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3q1 4 4 6.5t3 5.5a1 1 0 0 1-14 0 5 5 0 0 1 1-3 1 1 0 0 0 5 0c0-2-1.5-3-1.5-5q0-2 2.5-4"/></svg>
                                <span>Mobilitate și sănătate</span><span class="fitness-hero__quiz-check" aria-hidden="true"></span>
                            </button>
                        </div>
                        <div class="fitness-hero__response-time">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <span>Răspuns în 24h</span>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>

    {{-- ═══════════════ DESPRE ═══════════════ --}}
    <section id="despre" class="py-24 bg-gray-900">
        <div class="max-w-7xl mx-auto px-6 py-10 lg:py-16">
            <div class="text-center mb-10 lg:mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold tracking-tight playfair mb-4 text-white">De ce să lucrezi cu
                    mine?</h2>
                <div class="max-w-2xl mx-auto text-center md:text-left">
                    <ul class="text-gray-400 text-base md:text-lg list-none space-y-4 mt-6">
                        <li class="flex items-start text-left"><span class="mr-2 text-amber-500 select-none">•</span>
                            <span><strong>Experiență Directă:</strong> Am testat disciplina și optimizarea formei
                                fizice.</span>
                        </li>
                        <li class="flex items-start text-left"><span class="mr-2 text-amber-500 select-none">•</span>
                            <span><strong>Abordare 360°:</strong> Tehnicile de preparare fizică + planuri
                                nutriționale.</span>
                        </li>
                        <li class="flex items-start text-left"><span class="mr-2 text-amber-500 select-none">•</span>
                            <span><strong>Acreditări Oficiale:</strong> Programele mele sunt recunoscute oficial.</span>
                        </li>
                        <li class="flex items-start text-left"><span class="mr-2 text-amber-500 select-none">•</span>
                            <span><strong>Focus pe Rezultate Reale:</strong> Educație sportivă și sprijin
                                constant.</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center mt-16 lg:mt-24">
                <div>
                    <h3
                        class="text-3xl lg:text-4xl font-bold tracking-tight playfair mb-4 lg:mb-6 text-center lg:text-left text-white">
                        Pentru fiecare obiectiv</h3>
                    <p class="text-gray-400 text-base lg:text-lg mb-6 lg:mb-8 text-center lg:text-left">Indiferent dacă
                        vrei să slăbești, să câștigi masă musculară sau doar să te simți mai bine.</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <article class="p-5 bg-gray-800 rounded-2xl text-center">
                            <h4 class="font-semibold text-white mb-2">💪 Forță</h4>
                            <p class="text-gray-400 text-sm">Planuri progressive.</p>
                        </article>
                        <article class="p-5 bg-gray-800 rounded-2xl text-center">
                            <h4 class="font-semibold text-white mb-2">🔥 Ardere</h4>
                            <p class="text-gray-400 text-sm">Sesiuni HIIT.</p>
                        </article>
                        <article class="p-5 bg-gray-800 rounded-2xl text-center">
                            <h4 class="font-semibold text-white mb-2">🧘 Recuperare</h4>
                            <p class="text-gray-400 text-sm">Mobilitate și stretching.</p>
                        </article>
                    </div>
                </div>
                <div class="relative pt-6 lg:pt-0">
                    <img src="{{ asset('imagini/radu2.jpg') }}" alt="Antrenor și sportiv"
                        class="rounded-2xl shadow-2xl shadow-gray-800/50 w-full object-cover">
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════ PLANURI ═══════════════ --}}
    <section id="planuri" class="py-24 bg-gray-950">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-12">
                <h2 class="text-4xl font-bold tracking-tight playfair mb-6">Alege-ți planul</h2>
                <p class="text-gray-400 text-lg">Începe simplu și scalează când ești pregătit.</p>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <article class="p-8 bg-gray-800 rounded-3xl border border-gray-700 hover:border-orange-500 transition">
                    <div class="text-4xl font-bold text-orange-500 mb-2">Start</div>
                    <p class="text-gray-400 text-sm mb-6">Fără plată</p>
                    <ul class="space-y-3 text-gray-300 text-sm mb-8">
                        <li>O sesiune gratuită de încercare - 60 de minute</li>
                        <li>Ne vom concentra pe ceea ce ai nevoie</li>
                        <li>Hai să ne cunoaștem 💪</li>
                    </ul><a href="#contact"
                        class="block w-full px-8 py-3 bg-orange-600 text-white font-medium rounded-full hover:bg-orange-500 text-center">Alege</a>
                </article>
                <article
                    class="p-8 bg-gray-800 rounded-3xl border border-orange-500/50 hover:border-orange-500 transition">
                    <div class="text-4xl font-bold text-orange-500 mb-2">Standard</div>
                    <p class="text-gray-400 text-sm mb-6">Popular · 600 lei / lună</p>
                    <ul class="space-y-3 text-gray-300 text-sm mb-8">
                        <li>5 antrenamente / săptămână</li>
                        <li>Planuri personalizate</li>
                        <li>Consult nutriție lunar</li>
                    </ul><a href="#contact"
                        class="block w-full px-8 py-3 bg-orange-600 text-white font-medium rounded-full hover:bg-orange-500 text-center">Alege</a>
                </article>
                <article class="p-8 bg-gray-800 rounded-3xl border border-gray-700 hover:border-orange-500 transition">
                    <div class="text-4xl font-bold text-orange-500 mb-2">Personalizat</div>
                    <p class="text-gray-400 text-sm mb-6">-</p>
                    <ul class="space-y-3 text-gray-300 text-sm mb-8">
                        <li>Antrenamente nelimitate</li>
                        <li>1:1 cu antrenorul</li>
                        <li>Plan nutriție personalizat</li>
                    </ul><a href="#contact"
                        class="block w-full px-8 py-3 bg-orange-600 text-white font-medium rounded-full hover:bg-orange-500 text-center">Alege</a>
                </article>
            </div>
        </div>
    </section>

    {{-- ═══════════════ LOCAȚIE ═══════════════ --}}
    <section hidden id="locatie" class="bg-gray-900 py-20 md:py-24" aria-labelledby="locatie-titlu">
        <div class="mx-auto max-w-6xl px-6">
            <div class="mb-10 text-center">
                <p class="mb-3 text-xs font-semibold uppercase tracking-[0.22em] text-orange-500">Mă găsești aici</p>
                <h2 id="locatie-titlu" class="mb-3 text-3xl font-bold tracking-tight text-white playfair md:text-4xl">
                    Antrenamente la 18GYM
                </h2>
                <p class="text-gray-400">Strada Taberei 4, 400512 Cluj-Napoca</p>
            </div>

            <div class="overflow-hidden rounded-3xl border border-white/10">
                <iframe class="h-[360px] w-full md:h-[460px]"
                    src="https://maps.google.com/maps?q=18GYM%2C%20Strada%20Taberei%204%2C%20400512%20Cluj-Napoca&t=&z=16&ie=UTF8&iwloc=&output=embed"
                    title="Hartă Google - 18GYM, Strada Taberei 4, Cluj-Napoca"
                    aria-label="Hartă interactivă cu locația 18GYM din Cluj-Napoca" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>

            <div class="mt-6 text-center">
                <a href="https://www.google.com/maps/dir/?api=1&destination=18GYM%2C%20Strada%20Taberei%204%2C%20400512%20Cluj-Napoca"
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex items-center rounded-full border border-orange-500/50 px-6 py-3 text-sm font-semibold text-orange-400 transition-colors hover:border-orange-400 hover:bg-orange-500/10 hover:text-orange-300">
                    Deschide indicațiile în Google Maps
                </a>
            </div>
        </div>
    </section>

    {{-- ═══════════════ CARUSEL MODERN ═══════════════ --}}
    <section class="bg-gray-950 py-24" aria-labelledby="galerie-titlu">
        <div class="mx-auto max-w-6xl px-6">
            <header class="mb-12 space-y-3 text-center">
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-orange-500">
                    Galerie
                </p>

                <h2 id="galerie-titlu"
                    class="mx-auto max-w-3xl text-2xl font-bold tracking-tight text-white playfair lg:text-3xl">
                    Înainte să fiu antrenor, am fost propriul meu client
                </h2>

                <p class="text-base italic tracking-wide text-gray-400 playfair md:text-xl">
                    Am trecut prin proces ca să te pot ghida pe tine
                </p>
            </header>
        </div>

        <div class="carousel-shell">
            <div class="swiper mySwiper">
                <div class="swiper-wrapper">
                    @for ($copy = 0; $copy < 2; $copy++)
                        @foreach (range(1, 8) as $image)
                            <div class="swiper-slide" data-gallery-index="{{ $image - 1 }}">
                                <img src="{{ asset('imagini/carusel/' . $image . '.jpg') }}"
                                    alt="{{ $copy === 0 ? 'Imagine ' . $image : '' }}" />
                            </div>
                        @endforeach
                    @endfor
                </div>

                <div class="swiper-button-next" aria-label="Next slide"></div>
                <div class="swiper-button-prev" aria-label="Previous slide"></div>
                <div class="swiper-pagination" aria-label="Carousel pagination"></div>
            </div>
        </div>
        </div>
    </section>

    {{-- <!-- {{-- ═══════════════ CONTACT ═══════════════ --}}
    <section id="contact" class="py-24 bg-gray-950">
        <div class="max-w-2xl mx-auto px-6">
            <div>
                <div class="text-center mb-12">
                    <h2 class="text-4xl font-bold tracking-tight playfair mb-4">Hai să începem</h2>
                    <p class="text-gray-400">Scrie-mi și îți trimit un plan gratuit.</p>
                </div>
                <form hidden class="max-w-md mx-auto space-y-4"
                    onsubmit="event.preventDefault(); this.innerHTML='<p class=\'text-center text-orange-400 font-medium py-6\'>Mulțumesc! Te contactez curând.</p>';">
                    <input type="text" placeholder="Numele tău" required
                        class="w-full px-6 py-4 bg-gray-800 text-white rounded-xl text-sm border border-gray-700 focus:outline-none focus:border-orange-500 transition-colors">
                    <input type="email" placeholder="exemplu@email.com" required
                        class="w-full px-6 py-4 bg-gray-800 text-white rounded-xl text-sm border border-gray-700 focus:outline-none focus:border-orange-500 transition-colors">
                    <button type="submit"
                        class="w-full px-8 py-4 bg-orange-600 text-white font-medium rounded-full hover:bg-orange-500 transition-all duration-300">Trimite
                        cererea</button>
                </form>
            </div>
            <div class=" flex items-center justify-center gap-6 mt-10">
                <!-- Buton Apel Telefonic Direct (Adăugat la începutul listei pentru vizibilitate maximă) -->
                <a href="tel:+40742604057" aria-label="Sunați acum"
                    class="w-12 h-12 rounded-full bg-amber-600/20 border border-amber-500/30 flex items-center justify-center text-amber-400 hover:bg-amber-600 hover:text-white transition-all duration-300 shadow-lg shadow-amber-500/5">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                </a>
                <a href="https://wa.me/+40742604057?text=Salut, Coach Codoiu! Am văzut activitatea ta și aș dori să aflu mai multe detalii despre cum putem colabora. Când ai disponibilitate pentru o scurtă discuție?"
                    aria-label="WhatsApp"
                    class="w-12 h-12 rounded-full bg-green-600/20 border border-green-500/30 flex items-center justify-center text-green-400 hover:bg-green-600 hover:text-white transition-all duration-300"><svg
                        xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path
                            d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                    </svg></a>
                <a href="https://www.facebook.com/radu.codoiu" aria-label="Facebook"
                    class="w-12 h-12 rounded-full bg-blue-600/20 border border-blue-500/30 flex items-center justify-center text-blue-400 hover:bg-blue-600 hover:text-white transition-all duration-300"><svg
                        xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                    </svg></a>
                <a href="https://www.instagram.com/codoiu" aria-label="Instagram"
                    class="w-12 h-12 rounded-full bg-pink-600/20 border border-pink-500/30 flex items-center justify-center text-pink-400 hover:bg-pink-600 hover:text-white transition-all duration-300"><svg
                        xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round">
                        <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                        <circle cx="12" cy="12" r="5" />
                        <circle cx="17.5" cy="6.5" r="1.5" />
                    </svg></a>
            </div>
        </div>
    </section>

</x-app-layout>
