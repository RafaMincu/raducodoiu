<x-quiz-layout>
    <form class="quiz-app" id="fitness-quiz-form" action="{{ route('quiz.store') }}" method="post" novalidate>
        @csrf
        <input type="text" name="website" hidden tabindex="-1" autocomplete="off">

        <header class="quiz-topbar">
            <a class="quiz-brand" href="{{ route('home') }}" aria-label="RaduCodoiu, pagina principală">
                <img src="{{ asset('imagini/logo_rc.svg') }}" width="34" height="34" alt="">
                <span>Radu<span>Codoiu</span></span>
            </a>
            <a class="quiz-exit" href="{{ route('home') }}">Ieși din evaluare <span aria-hidden="true">×</span></a>
        </header>

        <main class="quiz-main">
            <section class="quiz-panel" data-quiz-panel aria-labelledby="quiz-question">
                <div class="quiz-card-top">
                    <img src="{{ asset('imagini/logo_rc.svg') }}" alt="" aria-hidden="true" width="30" height="30">
                    <span>Evaluare gratuită</span>
                </div>
                <div class="quiz-progress-meta" data-progress-meta>
                    <span>Evaluare personalizată</span>
                    <span data-step-count>Pasul 1 din 10</span>
                </div>
                <div class="quiz-progress-track" role="progressbar" aria-label="Progresul evaluării"
                    aria-valuemin="0" aria-valuemax="10" aria-valuenow="1" data-progress-track>
                    <span data-progress-bar></span>
                </div>

                <div class="quiz-question-content">
                    <p class="quiz-kicker" data-question-kicker>Obiectivul tău</p>
                    <h1 id="quiz-question" class="quiz-question" tabindex="-1" data-question-title>Ce schimbare vrei să obții?</h1>
                    <p class="quiz-description" data-question-description>Alege ce contează cel mai mult pentru tine acum.</p>
                    <div class="quiz-options" data-quiz-options role="group" aria-labelledby="quiz-question"></div>

                    <div class="quiz-profile" data-profile-fields hidden>
                        <label class="quiz-field">
                            <span>Vârsta ta <span aria-hidden="true">*</span></span>
                            <input type="number" name="age" min="18" max="100" step="1" required inputmode="numeric" autocomplete="off" placeholder="Ex. 32">
                            <small>Evaluarea este destinată persoanelor de 18 ani sau mai mult.</small>
                        </label>
                        <div class="quiz-field-grid">
                            <label class="quiz-field">
                                <span>Înălțime <small>(opțional)</small></span>
                                <span class="quiz-input-unit">
                                    <input type="number" name="height_cm" min="120" max="230" step="1" inputmode="numeric" autocomplete="off" placeholder="170">
                                    <span>cm</span>
                                </span>
                            </label>
                            <label class="quiz-field">
                                <span>Greutate <small>(opțional)</small></span>
                                <span class="quiz-input-unit">
                                    <input type="number" name="weight_kg" min="30" max="300" step="0.1" inputmode="decimal" autocomplete="off" placeholder="70">
                                    <span>kg</span>
                                </span>
                            </label>
                        </div>
                        <fieldset class="quiz-field quiz-sex-field">
                            <legend>Sex <small>(opțional)</small></legend>
                            <div class="quiz-sex-options">
                                <label class="quiz-sex-choice">
                                    <input type="radio" name="sex" value="male">
                                    <span>Bărbat</span>
                                </label>
                                <label class="quiz-sex-choice">
                                    <input type="radio" name="sex" value="female">
                                    <span>Femeie</span>
                                </label>
                                <label class="quiz-sex-choice">
                                    <input type="radio" name="sex" value="prefer_not_to_say">
                                    <span>Prefer să nu spun</span>
                                </label>
                            </div>
                        </fieldset>
                    </div>
                    <div class="quiz-response-time">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <span>Răspuns în 24h</span>
                    </div>
                </div>

                <div class="quiz-navigation">
                    <button class="quiz-back" type="button" data-quiz-back hidden><span aria-hidden="true">←</span> Înapoi</button>
                    <p class="quiz-status" role="status" aria-live="polite" data-quiz-status>Alege o variantă pentru a continua.</p>
                    <button class="quiz-continue" type="button" data-quiz-continue hidden>Continuă <span aria-hidden="true">→</span></button>
                </div>
            </section>

            <section class="quiz-panel quiz-lead-panel" data-lead-panel hidden aria-labelledby="quiz-result-title">
                <div class="quiz-complete-mark" aria-hidden="true">✓</div>
                <p class="quiz-kicker">Evaluare completă</p>
                <h1 id="quiz-result-title" class="quiz-question">Ai deja o direcție de pornire.</h1>
                <p class="quiz-description" data-result-description></p>
                <div class="quiz-result-summary" data-result-summary></div>
                @if ($canSubmitLead)
                    <p class="quiz-lead-intro">Lasă-mi datele tale dacă vrei să discutăm răspunsurile și următorii pași.</p>

                    <div class="quiz-contact-fields">
                        <label class="quiz-field">
                            <span>Numele tău</span>
                            <input type="text" name="name" maxlength="100" required autocomplete="name" placeholder="Cum te cheamă?">
                        </label>
                        <label class="quiz-field">
                            <span>Număr de telefon</span>
                            <input type="tel" name="phone" minlength="7" maxlength="25" required autocomplete="tel" inputmode="tel" placeholder="+40 7xx xxx xxx">
                        </label>
                    </div>

                    <label class="quiz-consent">
                        <input type="checkbox" name="consent" value="1" required>
                        <span>Îmi dau consimțământul explicit ca răspunsurile și datele mele (inclusiv vârsta și, dacă le completez, înălțimea, greutatea și sexul) să fie prelucrate numai pentru evaluare și contact. Înțeleg că administratorul primește pe Telegram prenumele meu și un buton către evaluarea din panoul securizat, fără telefon sau răspunsurile mele. Am citit <a href="{{ route('legal.privacy') }}" target="_blank" rel="noopener">Politica de confidențialitate</a>, <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener">Termenii</a> și <a href="{{ route('legal.cookies') }}" target="_blank" rel="noopener">Politica de cookies</a>.</span>
                    </label>

                    <p class="quiz-form-message" data-form-message role="alert" hidden></p>
                    <button class="quiz-submit" type="submit" data-submit-button>Trimite evaluarea <span aria-hidden="true">→</span></button>
                    <p class="quiz-privacy-note">Răspunsurile complete și numărul de telefon sunt păstrate securizat pe site și nu sunt trimise către WhatsApp sau Telegram. Administratorul primește pe Telegram prenumele tău și un buton către evaluarea din panoul securizat. Răspunsurile se șterg automat după 6 luni.</p>
                @else
                    <p class="quiz-lead-intro">Evaluarea este gata. Pentru a discuta recomandarea, mă poți suna direct.</p>
                    <a class="quiz-submit quiz-home-link" href="tel:+40742604057">Sună la 0742 604 057 <span aria-hidden="true">→</span></a>
                @endif
                <button class="quiz-back quiz-result-back" type="button" data-result-back><span aria-hidden="true">←</span> Revizuiește răspunsurile</button>
            </section>

            <section class="quiz-panel quiz-success-panel" data-success-panel hidden aria-labelledby="quiz-success-title">
                <div class="quiz-complete-mark" aria-hidden="true">✓</div>
                <p class="quiz-kicker">Cerere înregistrată</p>
                <h1 id="quiz-success-title" class="quiz-question">Mulțumesc pentru încredere.</h1>
                <p class="quiz-description" data-success-message></p>
                <a class="quiz-submit quiz-home-link" href="{{ route('home') }}">Înapoi la site <span aria-hidden="true">→</span></a>
            </section>

            <noscript><p class="quiz-noscript">Activează JavaScript pentru a completa evaluarea interactivă.</p></noscript>
        </main>
    </form>

    <script src="{{ asset('js/fitness-quiz.js') }}" defer></script>
</x-quiz-layout>
