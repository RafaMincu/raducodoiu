<x-app-layout>
    <section class="admin-leads">
        <header class="admin-leads__header">
            <div>
                <p class="admin-leads__eyebrow">RaduCodoiu · Administrare</p>
                <h1 class="admin-leads__title">Evaluări primite</h1>
                <p class="admin-leads__subtitle">Profilurile și răspunsurile celor care au completat evaluarea.</p>
            </div>
            <nav class="admin-leads__nav" aria-label="Navigare administrare">
                <a href="{{ route('admin.dashboard') }}">Dashboard admin</a>
                <a href="{{ route('home') }}">Înapoi la site</a>
            </nav>
        </header>

        @if (session('status'))
            <p class="admin-leads__status" role="status">{{ session('status') }}</p>
        @endif

        <div class="admin-leads__list">
            @forelse ($leads as $lead)
                @php
                    $sexVariant = match ($lead->sex) {
                        'female' => 'female',
                        'male' => 'male',
                        default => 'unspecified',
                    };
                    $sexLabel = match ($sexVariant) {
                        'female' => 'Femeie',
                        'male' => 'Bărbat',
                        default => 'Nespecificat',
                    };
                    $sexSymbol = match ($sexVariant) {
                        'female' => '♀',
                        'male' => '♂',
                        default => '·',
                    };
                    $height = filled($lead->height_cm) ? $lead->height_cm : null;
                    $weight = filled($lead->weight_kg) ? $lead->weight_kg : null;
                    $figureHeight = $height
                        ? round(140 + (((float) $height - 120) / 110 * 50))
                        : 165;
                    $whatsappPhone = preg_replace('/\D+/', '', $lead->phone) ?? '';
                    if (str_starts_with($whatsappPhone, '00')) {
                        $whatsappPhone = substr($whatsappPhone, 2);
                    } elseif (str_starts_with($whatsappPhone, '0')) {
                        $whatsappPhone = '40' . substr($whatsappPhone, 1);
                    }
                    $whatsappAvailable = strlen($whatsappPhone) >= 8 && strlen($whatsappPhone) <= 15;
                    $whatsappMessage = "Bună, {$lead->name}! Sunt Radu Codoiu. Am primit evaluarea ta și aș vrea să vorbim câteva minute despre obiectivul tău. Ai disponibilitate să ne auzim? Când ți-ar fi convenabil?";
                    $whatsappUrl = 'https://wa.me/' . $whatsappPhone . '?text=' . rawurlencode($whatsappMessage);
                    $answerLabels = [
                        'goal' => 'Obiectiv',
                        'obstacle' => 'Provocare',
                        'support' => 'Sprijin dorit',
                        'location' => 'Loc de antrenament',
                        'experience' => 'Experiență',
                        'coaching' => 'Antrenor personal',
                        'availability' => 'Disponibilitate',
                        'motivation' => 'Motivație',
                        'start' => 'Când începe',
                    ];
                    $answerValues = [
                        'weight_loss' => 'Slăbire și definire',
                        'muscle_gain' => 'Masă musculară',
                        'strength' => 'Forță',
                        'energy' => 'Energie și mobilitate',
                        'consistency' => 'Consecvență',
                        'no_plan' => 'Plan și progres',
                        'plateau' => 'Depășirea stagnării',
                        'training_plan' => 'Program de antrenament',
                        'accountability' => 'Feedback constant',
                        'both' => 'Antrenament și nutriție',
                        'gym_cluj' => 'Sală · Cluj-Napoca',
                        'online' => 'Online',
                        'mixed' => 'Sală și online',
                        'undecided' => 'Încă nu s-a decis',
                        'beginner' => 'Începător',
                        'returning' => 'Revine după pauză',
                        'intermediate' => 'Intermediar',
                        'advanced' => 'Avansat',
                        'never' => 'Nu a mai lucrat cu un antrenor',
                        'positive' => 'Experiență bună',
                        'not_a_fit' => 'Experiență nepotrivită',
                        'one_two' => '1–2 zile pe săptămână',
                        'three' => '3 zile pe săptămână',
                        'four_plus' => '4 sau mai multe zile',
                        'now' => 'Cât mai curând',
                        'soon' => 'În următoarele 2–4 săptămâni',
                        'exploring' => 'Doar se informează',
                    ];
                @endphp

                <article id="lead-{{ $lead->id }}" class="lead-card">
                    <aside class="lead-visual" aria-label="Profil fizic: {{ $sexLabel }}">
                        <div class="lead-visual__heading">
                            <span>PROFIL FIZIC</span>
                            <span>#{{ str_pad((string) $lead->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        <div class="lead-visual__artboard">
                            <span class="lead-visual__orbit" aria-hidden="true"></span>
                            <div class="lead-visual__metric lead-visual__metric--age">
                                <span>VÂRSTĂ</span>
                                <strong>{{ $lead->age }}<small>ani</small></strong>
                            </div>
                            <div class="lead-visual__metric lead-visual__metric--height">
                                <span>ÎNĂLȚIME</span>
                                <strong>{{ $height ?? '—' }}<small>cm</small></strong>
                                <span class="lead-visual__ruler" aria-hidden="true"></span>
                            </div>
                            <div class="lead-visual__metric lead-visual__metric--weight">
                                <span>GREUTATE</span>
                                <strong>{{ $weight ?? '—' }}<small>kg</small></strong>
                                <span class="lead-visual__weight-mark" aria-hidden="true">
                                    <i></i><i></i><i></i><i></i><i></i>
                                </span>
                            </div>
                            <div class="lead-visual__person" style="--lead-figure-height: {{ $figureHeight }}px">
                                <svg viewBox="0 0 140 240" aria-hidden="true" focusable="false">
                                    <ellipse class="lead-visual__shadow" cx="70" cy="231" rx="31" ry="5" />
                                    @if ($sexVariant === 'female')
                                        <path class="lead-visual__hair" d="M58 20c-5 3-5 13-2 22l4 9 5-3-3-13 2-11zm24 0c5 3 5 13 2 22l-4 9-5-3 3-13-2-11z" />
                                    @endif
                                    <circle class="lead-visual__body" cx="70" cy="25" r="13" />
                                    @if ($sexVariant === 'female')
                                        <path class="lead-visual__hair" d="M57 25c-3-12 3-21 13-22 11-1 17 7 14 22-4-4-8-8-10-12-4 6-10 10-17 12z" />
                                        <path class="lead-visual__body" d="M59 51c-5 2-10 6-12 12l8 28 7 20-8 17c10 7 24 7 34 0l-8-17 7-20 8-28c-2-6-7-10-12-12l-7 6h-10z" />
                                    @elseif ($sexVariant === 'male')
                                        <path class="lead-visual__body" d="M55 51c-6 2-11 6-14 12l9 26 6 22-8 17c12 7 32 7 44 0l-8-17 6-22 9-26c-3-6-8-10-14-12l-7 6h-16z" />
                                    @else
                                        <path class="lead-visual__body" d="M57 51c-6 2-10 6-13 12l8 27 6 21-8 17c11 7 29 7 40 0l-8-17 6-21 8-27c-3-6-7-10-13-12l-7 6h-12z" />
                                    @endif
                                    <path class="lead-visual__limbs" d="m49 61-12 42m54-42 12 42M61 125l-5 98m23-98 5 98" />
                                </svg>
                            </div>
                        </div>

                        <div class="lead-visual__gender">
                            <span class="lead-visual__gender-mark" aria-hidden="true">{{ $sexSymbol }}</span>
                            <span>{{ $sexLabel }}</span>
                            <span class="lead-visual__illustration">ILUSTRAȚIE ORIENTATIVĂ</span>
                        </div>
                    </aside>

                    <div class="lead-card__content">
                        <header class="lead-card__header">
                            <div class="lead-card__identity">
                                <p class="lead-card__received">
                                    <span aria-hidden="true"></span>
                                    <time datetime="{{ $lead->created_at->toIso8601String() }}">
                                        Evaluare primită · {{ $lead->created_at->format('d.m.Y, H:i') }}
                                    </time>
                                </p>
                                <h2>{{ $lead->name }}</h2>
                                <div class="lead-card__contact">
                                    <a class="lead-card__phone" href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a>
                                    @if ($whatsappAvailable)
                                        <a
                                            class="lead-card__whatsapp"
                                            href="{{ $whatsappUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Deschide WhatsApp pentru {{ $lead->name }} într-o filă nouă"
                                        >
                                            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                                <path d="M20.2 11.8a8.2 8.2 0 0 1-12.1 7.1L3 20l1.2-4.9a8.2 8.2 0 1 1 16-3.3Z" />
                                                <path d="M8.2 8.1c.2-.5.4-.5.7-.5h.5c.2 0 .4.1.5.4l.7 1.7c.1.2 0 .4-.1.6l-.5.6c-.2.2-.2.4 0 .6.6 1 1.4 1.8 2.4 2.3.2.1.4.1.6-.1l.7-.8c.2-.2.4-.2.6-.1l1.6.8c.2.1.4.2.4.4 0 .3-.2 1.1-.7 1.5-.5.5-1.2.7-2 .5-1-.2-2.2-.8-3.5-1.9-1.1-.9-1.9-2.1-2.3-3.2-.4-1.1-.2-2 .2-2.8Z" />
                                            </svg>
                                            <span>Deschide WhatsApp</span>
                                        </a>
                                    @else
                                        <span class="lead-card__whatsapp-unavailable">Număr indisponibil pentru WhatsApp</span>
                                    @endif
                                </div>
                            </div>
                            <form method="post" action="{{ route('quiz-leads.destroy', $lead) }}" onsubmit="return confirm('Ștergi această evaluare?');">
                                @csrf
                                @method('delete')
                                <button class="lead-card__delete" type="submit" aria-label="Șterge evaluarea pentru {{ $lead->name }}">
                                    <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                        <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                    </svg>
                                    <span>Șterge</span>
                                </button>
                            </form>
                        </header>

                        <div class="lead-card__contact-state">
                            @if ($lead->contacted_at)
                                <span class="lead-card__contact-badge lead-card__contact-badge--done">Contactat</span>
                                <time datetime="{{ $lead->contacted_at->toIso8601String() }}">
                                    {{ $lead->contacted_at->format('d.m.Y, H:i') }}
                                </time>
                            @else
                                <span class="lead-card__contact-badge">De contactat</span>
                            @endif
                            @if ($lead->telegram_link_sent_at)
                                <span class="lead-card__telegram-badge lead-card__telegram-badge--sent">Link Telegram trimis cu succes</span>
                                <time datetime="{{ $lead->telegram_link_sent_at->toIso8601String() }}">
                                    {{ $lead->telegram_link_sent_at->format('d.m.Y, H:i') }}
                                </time>
                            @else
                                <span class="lead-card__telegram-badge">Link Telegram neconfirmat</span>
                            @endif
                            <form method="post" action="{{ route('quiz-leads.toggle-contacted', $lead) }}">
                                @csrf
                                @method('patch')
                                <button type="submit">
                                    {{ $lead->contacted_at ? 'Marchează necontactat' : 'Marchează contactat' }}
                                </button>
                            </form>
                        </div>

                        <section class="lead-answers" aria-label="Răspunsurile evaluării">
                            <div class="lead-answers__heading">
                                <div>
                                    <h3>Direcție și preferințe</h3>
                                    <p>Răspunsurile oferite în quiz</p>
                                </div>
                                <span>{{ count($lead->answers) + 1 }} RĂSPUNSURI</span>
                            </div>
                            <dl class="lead-answers__grid">
                                @foreach ($lead->answers as $key => $answer)
                                    @php
                                        $answerValue = $key === 'motivation'
                                            ? $answer . ' / 10'
                                            : ($answerValues[$answer] ?? str_replace('_', ' ', $answer));
                                    @endphp
                                    <div class="lead-answer">
                                        <dt>{{ $answerLabels[$key] ?? ucfirst($key) }}</dt>
                                        <dd>{{ $answerValue }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        </section>

                        <footer class="lead-card__footer">
                            <span>Datele se șterg automat după <time datetime="{{ $lead->delete_after->toDateString() }}">{{ $lead->delete_after->format('d.m.Y') }}</time></span>
                            <span>Consimțământ înregistrat</span>
                        </footer>
                    </div>
                </article>
            @empty
                <p class="admin-leads__empty">Nu există evaluări înregistrate.</p>
            @endforelse
        </div>

        <div class="admin-leads__pagination">{{ $leads->links() }}</div>
    </section>

    @if (request()->integer('lead'))
        <script>
            (function () {
                var requestedLead = document.getElementById('lead-{{ request()->integer('lead') }}');
                if (requestedLead) {
                    requestedLead.scrollIntoView({ block: 'start' });
                }
            })();
        </script>
    @endif
</x-app-layout>
