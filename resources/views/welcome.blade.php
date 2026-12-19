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
        <script src="{{ asset('js/testimonials.js') }}" defer></script>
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
    <section id="despre" aria-labelledby="despre-heading" class="py-12 lg:py-20 bg-gray-900">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
                <div class="max-w-2xl mx-auto lg:mx-0">
                    <h2 id="despre-heading"
                        class="text-3xl lg:text-4xl font-bold tracking-tight playfair mb-4 text-center lg:text-left text-white">
                        De ce să lucrezi cu mine?</h2>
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
                <div class="relative">
                    <img src="{{ asset('imagini/radu2.jpg') }}" alt="Antrenor și sportiv"
                        class="rounded-2xl shadow-2xl shadow-gray-800/50 w-full object-cover">
                </div>
            </div>
            <div class="mt-12 border-t border-white/10 pt-10 lg:mt-16 lg:pt-12">
                <div class="max-w-3xl mb-8 text-center lg:text-left">
                    <h3
                        class="text-3xl lg:text-4xl font-bold tracking-tight playfair mb-3 text-white">
                        Pentru fiecare obiectiv</h3>
                    <p class="text-gray-400 text-base lg:text-lg">Indiferent dacă vrei să slăbești, să câștigi masă
                        musculară sau doar să te simți mai bine.</p>
                </div>
                <div class="grid grid-cols-1 gap-px overflow-hidden rounded-2xl border border-white/10 bg-white/10 sm:grid-cols-3">
                    <article class="bg-gray-900 p-6 lg:p-7">
                        <svg class="mb-5 h-7 w-7 text-orange-500" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M6 8v8M3 10v4M18 8v8M21 10v4M6 12h12" />
                        </svg>
                        <h4 class="text-xl font-bold text-white">Forță</h4>
                        <p class="mt-2 text-sm leading-6 text-gray-400">Progres controlat, adaptat nivelului și obiectivului tău.</p>
                    </article>
                    <article class="bg-gray-900 p-6 lg:p-7">
                        <svg class="mb-5 h-7 w-7 text-orange-500" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 22c4.4 0 8-3.3 8-7.5 0-3-1.7-5.5-4.5-7.5.1 2.2-.9 3.8-2.5 4.7.2-3.3-1.5-6.5-4.5-8.7.2 3.8-4.5 6.5-4.5 11.5C4 18.7 7.6 22 12 22Z" />
                        </svg>
                        <h4 class="text-xl font-bold text-white">Ardere</h4>
                        <p class="mt-2 text-sm leading-6 text-gray-400">Antrenament și alimentație susținute pentru rezultate durabile.</p>
                    </article>
                    <article class="bg-gray-900 p-6 lg:p-7">
                        <svg class="mb-5 h-7 w-7 text-orange-500" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="5" r="2" />
                            <path d="M12 7v5M8 10l4 2 4-2M12 12l-3 5M12 12l3 5M9 17l-3 3M15 17l3 3" />
                        </svg>
                        <h4 class="text-xl font-bold text-white">Recuperare</h4>
                        <p class="mt-2 text-sm leading-6 text-gray-400">Mobilitate, echilibru și revenire treptată, potrivite stilului tău de viață.</p>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ═══════════════ TESTIMONIALE ═══════════════ --}}
    @php
        $testimonialItems = [
            [
                'category' => 'transformare',
                'category_label' => 'Transformare',
                'name' => 'Iernutan',
                'initials' => 'I',
                'metric' => '-35 kg',
                'metric_label' => 'de la 110 kg la 75 kg',
                'quote' => 'Încă un stil de viață schimbat! De la o viață normală, cu ieșiri și distracții specifice vârstei, la un sportiv adevărat! Disciplina și încrederea în proces au dus la acest rezultat de care sunt foarte mândru! De la 110 kg la 75 kg și direct pe scena Campionatului Național de culturism și fitness. Felicitări, bro! 🔥❤️ Dacă vrei și tu să începi o pregătire de concurs și vrei un antrenor implicat și 100% acolo pentru tine, te aștept cu un mesaj în privat!',
                'program' => 'Relatare de la Radu Codoiu',
                'source' => 'Radu Codoiu · antrenor',
                'comparison_images' => [
                    [
                        'label' => 'Înainte',
                        'image' => 'testimoniale/testimonial-04-before.jpeg',
                        'alt' => 'Iernutan înainte de transformare, la 110 kg',
                        'show_label' => true,
                    ],
                    [
                        'label' => 'După',
                        'image' => 'testimoniale/testimonial-04-after.jpeg',
                        'alt' => 'Iernutan după transformare, la 75 kg',
                        'show_label' => true,
                    ],
                ],
            ],
            [
                'category' => 'transformare',
                'category_label' => 'Transformare',
                'name' => 'Cristina Adam',
                'initials' => 'CA',
                'metric' => '-8 kg',
                'metric_label' => 'în 3 luni',
                'quote' => 'Ce se poate întâmpla în 3 luni? Vă poate spune Cristina Adam. Poți să îți schimbi complet aspectul, condiția fizică și stilul de viață și să privești totul dintr-o perspectivă cu totul nouă. Este una dintre cele mai rapide transformări, așa că mă bucur că am făcut parte din proces. Felicitări!',
                'program' => 'Relatare de la Radu Codoiu',
                'source' => 'Radu Codoiu · antrenor',
                'comparison_images' => [
                    [
                        'label' => 'Înainte',
                        'image' => 'testimoniale/testimonial-02-before.jpeg',
                        'alt' => 'Cristina Adam înainte de transformare, cu -10 cm în talie',
                        'show_label' => true,
                    ],
                    [
                        'label' => 'După',
                        'image' => 'testimoniale/testimonial-02-after.jpeg',
                        'alt' => 'Cristina Adam după transformare, cu -8 kg',
                        'show_label' => true,
                    ],
                ],
            ],
            [
                'category' => 'transformare',
                'category_label' => 'Transformare',
                'name' => 'Ahmet',
                'initials' => 'A',
                'metric' => '-12 kg',
                'metric_label' => 'în 8 luni',
                'quote' => 'O nouă transformare în echipă. Ahmet a venit la mine în ianuarie cu dorința de a slăbi câteva kilograme. I-am spus că, dacă o să aibă încredere în proces, poate să își schimbe total stilul de viață. 8 luni mai târziu: -12kg, 3-4 antrenamente pe săptămână, 25 de minute de cardio zilnic, 3-4 mese gătite și merge peste tot cu mâncarea la caserolă. Sunt foarte mândru de acest rezultat, mulțumesc pentru încrederea acordată!!🔥',
                'program' => 'Relatare de la Radu Codoiu',
                'source' => 'Radu Codoiu · antrenor',
                'comparison_images' => [
                    [
                        'label' => 'Înainte',
                        'image' => 'testimoniale/testimonial-03-before.jpeg',
                        'alt' => 'Ahmet înainte de transformare, cu 87 kg',
                        'show_label' => true,
                    ],
                    [
                        'label' => 'După',
                        'image' => 'testimoniale/testimonial-03-after.jpeg',
                        'alt' => 'Ahmet după transformare, cu 75 kg',
                        'show_label' => true,
                    ],
                ],
            ],
            [
                'category' => 'transformare',
                'category_label' => 'Transformare',
                'name' => 'Sergiu',
                'initials' => 'S',
                'metric' => '07.2026–09.2026',
                'metric_label' => 'transformare',
                'quote' => 'Sergiu este unul dintre cei mai antrenați și pregătiți clienți ai mei. Cu toate că arăta foarte bine înainte și nu avea nevoie urgentă de un antrenor, a decis să apeleze la mine pentru ceva mai specific, pentru a-și maximiza progresul. Nu îmi place să pun transformări așa rapide, dar și eu am rămas uimit de transformarea lui, având în vedere că ne vedem aproape zilnic. Sergiu este dovada clară că oricine poate apela la cineva mai pregătit și că avem mereu ceva de învățat. Abia aștept să ajungem la scopul pe care și l-a propus.',
                'program' => 'Relatare de la Radu Codoiu',
                'source' => 'Radu Codoiu · antrenor',
                'comparison_images' => [
                    [
                        'label' => 'Înainte',
                        'image' => 'testimoniale/testimonial-01-before.png',
                        'alt' => 'Sergiu înainte de transformare, iulie 2026',
                        'show_label' => true,
                    ],
                    [
                        'label' => 'După',
                        'image' => 'testimoniale/testimonial-01-after.png',
                        'alt' => 'Sergiu după transformare, septembrie 2026',
                        'show_label' => true,
                    ],
                ],
            ],
        ];

    @endphp

        <section id="testimoniale" class="testimonial-demo" aria-labelledby="testimoniale-titlu">
            <div class="testimonial-demo__inner">
                <header class="testimonial-demo__header">
                    <div>
                        <h2 id="testimoniale-titlu" class="testimonial-demo__title">
                            Transformări care <span>inspiră.</span>
                        </h2>
                    </div>
                </header>

                <div class="testimonial-demo__carousel" role="region" aria-roledescription="carousel"
                    data-single-card="{{ count($testimonialItems) === 1 ? 'true' : 'false' }}"
                    data-card-count="{{ count($testimonialItems) }}"
                    data-has-overflow="false"
                    aria-label="Povești de transformare și testimoniale">
                    <div class="testimonial-demo__track" id="testimonial-demo-track" data-testimonial-track
                        tabindex="0" aria-label="Listă de testimoniale">
                        @foreach ($testimonialItems as $testimonial)
                            <article class="testimonial-story{{ !empty($testimonial['comparison_images']) ? ' testimonial-story--comparison' : '' }}"
                                data-category="{{ $testimonial['category'] }}"
                                role="group" aria-roledescription="slide"
                                aria-label="{{ $loop->iteration }} din {{ count($testimonialItems) }}: {{ $testimonial['name'] }}">
                                @if (!empty($testimonial['comparison_images']))
                                    <div class="testimonial-story__media testimonial-story__media--comparison"
                                        role="group" aria-label="Fotografii înainte și după pentru {{ $testimonial['name'] }}">
                                        @foreach ($testimonial['comparison_images'] as $comparisonImage)
                                            <figure class="testimonial-story__panel">
                                                <img class="testimonial-story__panel-image"
                                                    src="{{ asset('imagini/' . $comparisonImage['image']) }}"
                                                    alt="{{ $comparisonImage['alt'] }}" loading="eager" decoding="async">
                                                @if (!empty($comparisonImage['show_label']))
                                                    <figcaption>{{ $comparisonImage['label'] }}</figcaption>
                                                @endif
                                            </figure>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="testimonial-story__media"
                                        data-image-fit="{{ $testimonial['image_fit'] ?? 'cover' }}">
                                        <img src="{{ asset('imagini/' . $testimonial['image']) }}"
                                            alt="{{ $testimonial['image_alt'] ?? ('Imagine testimonial pentru ' . $testimonial['name']) }}"
                                            loading="eager" decoding="async">
                                    </div>
                                @endif
                                <div class="testimonial-story__copy">
                                    <div class="testimonial-story__text">
                                        <strong>{{ $testimonial['name'] }}</strong>
                                        <details class="testimonial-story__details">
                                            <summary>
                                                <span class="testimonial-story__details-preview">{{ \Illuminate\Support\Str::words($testimonial['quote'], 30, '…') }}</span>
                                                <span class="testimonial-story__details-expand">Citește povestea completă</span>
                                                <span class="testimonial-story__details-collapse">Restrânge</span>
                                            </summary>
                                            <blockquote>{{ $testimonial['quote'] }}</blockquote>
                                        </details>
                                        @if (!empty($testimonial['source']))
                                            <cite class="testimonial-story__source">{{ $testimonial['source'] }}</cite>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="testimonial-demo__toolbar" role="group" aria-label="Navigare testimoniale">
                        <button type="button" class="testimonial-demo__arrow" data-testimonial-prev
                            aria-label="Testimonial anterior" aria-controls="testimonial-demo-track">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                        </button>
                        <button type="button" class="testimonial-demo__arrow" data-testimonial-next
                            aria-label="Testimonial următor" aria-controls="testimonial-demo-track">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                        </button>
                    </div>

                    <div class="testimonial-demo__progress" role="progressbar"
                        aria-label="Progres în lista testimonialelor" aria-valuemin="1"
                        aria-valuemax="{{ count($testimonialItems) }}"
                        aria-valuenow="1" data-testimonial-progress>
                        <span></span>
                    </div>
                </div>

                <p class="mt-8 text-center text-sm text-gray-400">Mai multe rezultate și activitate:</p>
                <div class="testimonial-demo__social mt-3 flex flex-wrap items-center justify-center gap-3"
                    data-testimonial-social aria-label="Urmărește activitatea lui Radu">
                    <a href="https://www.facebook.com/radu.codoiu" target="_blank" rel="noopener noreferrer"
                        aria-label="Facebook Radu Codoiu"
                        class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/10 px-4 text-sm font-semibold text-gray-300 transition-colors hover:border-orange-500/50 hover:text-white">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                        </svg>
                        Facebook
                    </a>
                    <a href="https://www.instagram.com/codoiu" target="_blank" rel="noopener noreferrer"
                        aria-label="Instagram Radu Codoiu"
                        class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/10 px-4 text-sm font-semibold text-gray-300 transition-colors hover:border-orange-500/50 hover:text-white">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" aria-hidden="true">
                            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
                            <circle cx="12" cy="12" r="5" />
                            <circle cx="17.5" cy="6.5" r="1.5" />
                        </svg>
                        Instagram
                    </a>
                </div>
            </div>
        </section>

    {{-- ═══════════════ PLANURI ═══════════════ --}}
    <section id="planuri" class="py-24 bg-gray-950">
        <div class="max-w-7xl mx-auto px-6">
            <div class="mb-12">
                <h2 class="text-4xl font-bold tracking-tight playfair mb-6">Cum vrei să începem?</h2>
                <p class="text-gray-400 text-lg">Alege primul pas potrivit pentru tine. Nu este nevoie să ai totul decis.</p>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <article class="p-8 bg-gray-800 rounded-3xl border border-gray-700 hover:border-orange-500 transition">
                    <div class="text-4xl font-bold text-orange-500 mb-2">Start</div>
                    <p class="text-gray-400 text-sm mb-6">Fără plată</p>
                    <ul class="space-y-3 text-gray-300 text-sm mb-8">
                        <li>O sesiune gratuită de încercare - 60 de minute</li>
                        <li>Ne vom concentra pe ceea ce ai nevoie</li>
                        <li>Hai să ne cunoaștem 💪</li>
                    </ul>
                    <a href="https://wa.me/40742604057?text={{ rawurlencode('Salut, Radu! Aș vrea să programez sesiunea gratuită de 60 de minute din planul Start. Când ai disponibilitate?') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="mt-3 inline-flex w-full min-h-14 items-center justify-center gap-3 rounded-full border border-green-500/40 px-4 py-2.5 text-left text-gray-300 transition-colors hover:border-green-400 hover:text-green-300">
                        <svg class="h-6 w-6 shrink-0 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                        <span class="font-semibold">Rezervă sesiunea gratuită</span>
                    </a>
                </article>
                <article
                    class="p-8 bg-gray-800 rounded-3xl border border-orange-500/50 hover:border-orange-500 transition">
                    <div class="text-4xl font-bold text-orange-500 mb-2">Standard</div>
                    <p class="text-gray-400 text-sm mb-6">Popular · 600 lei / lună</p>
                    <ul class="space-y-3 text-gray-300 text-sm mb-8">
                        <li>5 antrenamente / săptămână</li>
                        <li>Planuri personalizate</li>
                        <li>Consult nutriție lunar</li>
                    </ul>
                    <a href="https://wa.me/40742604057?text={{ rawurlencode('Salut, Radu! Mă interesează planul Standard și aș vrea să discutăm detaliile.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="mt-3 inline-flex w-full min-h-14 items-center justify-center gap-3 rounded-full border border-green-500/40 px-4 py-2.5 text-left text-gray-300 transition-colors hover:border-green-400 hover:text-green-300">
                        <svg class="h-6 w-6 shrink-0 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                        <span class="font-semibold">Întreabă despre Standard</span>
                    </a>
                </article>
                <article class="p-8 bg-gray-800 rounded-3xl border border-gray-700 hover:border-orange-500 transition">
                    <div class="text-4xl font-bold text-orange-500 mb-2">Personalizat</div>
                    <p class="text-gray-400 text-sm mb-6">Preț comunicat la cerere</p>
                    <ul class="space-y-3 text-gray-300 text-sm mb-8">
                        <li>Antrenamente nelimitate</li>
                        <li>1:1 cu antrenorul</li>
                        <li>Plan nutriție personalizat</li>
                    </ul>
                    <a href="https://wa.me/40742604057?text={{ rawurlencode('Salut, Radu! Mă interesează un plan personalizat și aș vrea să aflu mai multe.') }}"
                        target="_blank" rel="noopener noreferrer"
                        class="mt-3 inline-flex w-full min-h-14 items-center justify-center gap-3 rounded-full border border-green-500/40 px-4 py-2.5 text-left text-gray-300 transition-colors hover:border-green-400 hover:text-green-300">
                        <svg class="h-6 w-6 shrink-0 text-green-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                        <span class="font-semibold">Cere detalii despre Personalizat</span>
                    </a>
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
    <section id="galerie-radu" class="bg-gray-950 py-24" aria-labelledby="galerie-titlu">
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
    </section>

    {{-- ═══════════════ CONTACT ═══════════════ --}}
    <section id="contact" class="relative isolate overflow-hidden bg-gray-950 py-20 sm:py-28">
        <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10">
            <div class="absolute left-1/2 top-0 h-80 w-80 -translate-x-1/2 rounded-full bg-orange-600/10 blur-3xl"></div>
            <div class="absolute right-0 top-1/3 h-64 w-64 rounded-full bg-emerald-500/[0.06] blur-3xl"></div>
        </div>

        <div class="mx-auto max-w-6xl px-5 sm:px-6">
            <header class="mx-auto mb-10 max-w-3xl text-center sm:mb-12">
                <p class="mb-4 inline-flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.24em] text-orange-400">
                    <span class="h-px w-7 bg-orange-500/70"></span>
                    Contact
                    <span class="h-px w-7 bg-orange-500/70"></span>
                </p>
                <h2 class="text-3xl font-bold tracking-tight text-white playfair sm:text-4xl lg:text-5xl">
                    Hai să stabilim primul pas
                </h2>
                <p class="mx-auto mt-4 max-w-2xl text-base leading-7 text-gray-400 sm:text-lg">
                    Alege varianta potrivită pentru tine: începe cu o evaluare ghidată sau discută direct cu mine.
                </p>
            </header>

            <div class="grid gap-4 md:grid-cols-2">
                <article class="group flex h-full flex-col rounded-3xl border border-orange-500/25 bg-gray-900/80 p-6 shadow-xl shadow-black/10 transition duration-300 hover:-translate-y-1 hover:border-orange-500/50 hover:shadow-orange-950/20 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-orange-500/10 text-orange-400 ring-1 ring-inset ring-orange-500/20">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M8 6h13M8 12h13M8 18h13" />
                                <path d="M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </div>
                        <span class="rounded-full border border-orange-500/20 bg-orange-500/[0.06] px-3 py-1.5 text-[10px] font-semibold uppercase tracking-[0.18em] text-orange-300">
                            Recomandat
                        </span>
                    </div>

                    <h3 class="mt-6 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                        Începe cu evaluarea
                    </h3>
                    <p class="mt-3 max-w-xl text-sm leading-6 text-gray-400 sm:text-base">
                        Răspunde la 10 întrebări despre obiectivul, experiența și programul tău. Împreună conturăm următorul pas.
                    </p>

                    <div class="mt-auto flex flex-col gap-4 pt-7 sm:flex-row sm:items-center sm:justify-between">
                        <span class="text-xs font-medium tracking-wide text-gray-500">10 întrebări <span class="mx-1.5 text-gray-700">·</span> Gratuit</span>
                        <a href="{{ route('quiz') }}"
                            class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full bg-orange-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-950/30 transition hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400">
                            Începe evaluarea gratuită
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    </div>
                </article>

                <article class="group flex h-full flex-col rounded-3xl border border-emerald-500/20 bg-gray-900/80 p-6 shadow-xl shadow-black/10 transition duration-300 hover:-translate-y-1 hover:border-emerald-500/40 hover:shadow-emerald-950/20 sm:p-8">
                    <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/10 text-emerald-400 ring-1 ring-inset ring-emerald-500/20">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z" />
                        </svg>
                    </div>

                    <p class="mt-6 text-xs font-semibold uppercase tracking-[0.18em] text-emerald-400">
                        Conversație directă
                    </p>
                    <h3 class="mt-2 text-2xl font-semibold tracking-tight text-white sm:text-3xl">
                        Scrie-mi pe WhatsApp
                    </h3>
                    <p class="mt-3 text-sm leading-6 text-gray-400 sm:text-base">
                        Ai o întrebare despre antrenamente, planuri sau colaborare? Scrie-mi și discutăm.
                    </p>

                    <div class="mt-auto pt-7">
                        <a href="https://wa.me/40742604057?text={{ rawurlencode('Salut, Radu! Am văzut site-ul tău și aș vrea să discutăm despre antrenamente. Cum putem începe?') }}"
                            target="_blank" rel="noopener noreferrer"
                            class="inline-flex min-h-12 items-center justify-center gap-2 rounded-full border border-emerald-500/40 px-5 py-3 text-sm font-semibold text-emerald-300 transition hover:border-emerald-400 hover:bg-emerald-500/10 hover:text-emerald-200 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-emerald-400">
                            Deschide WhatsApp
                            <svg class="h-4 w-4 transition-transform group-hover:translate-x-0.5" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true">
                                <path d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </a>
                    </div>
                </article>
            </div>

            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <a href="tel:+40742604057"
                    class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.02] px-5 py-4 transition hover:border-orange-500/30 hover:bg-white/[0.04] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-500/10 text-orange-400">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                    </span>
                    <span>
                        <span class="block text-xs font-medium uppercase tracking-[0.14em] text-gray-500">Telefon</span>
                        <span class="mt-1 block font-semibold text-white transition group-hover:text-orange-200">0742 604 057</span>
                    </span>
                </a>

                <a href="https://www.google.com/maps/dir/?api=1&destination=18GYM%2C%20Strada%20Taberei%204%2C%20400512%20Cluj-Napoca"
                    target="_blank" rel="noopener noreferrer"
                    class="group flex items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.02] px-5 py-4 transition hover:border-orange-500/30 hover:bg-white/[0.04] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-400">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-orange-500/10 text-orange-400">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                    </span>
                    <span>
                        <span class="block text-xs font-medium uppercase tracking-[0.14em] text-gray-500">Locație</span>
                        <span class="mt-1 block font-semibold text-white transition group-hover:text-orange-200">18GYM · Strada Taberei 4</span>
                    </span>
                </a>
            </div>

            <p class="mt-6 text-center text-sm text-gray-500">
                Antrenamente în sală sau online.
            </p>
        </div>
    </section>

</x-app-layout>
