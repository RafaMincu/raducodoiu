<x-app-layout>
    <section class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-400">RaduCodoiu · Administrare</p>
                <h1 class="mt-2 text-3xl font-bold text-white">Dashboard admin</h1>
                <p class="mt-2 text-sm text-gray-400">Sumar și evaluări primite prin quiz.</p>
            </div>
            <a class="inline-flex min-h-11 items-center justify-center rounded-full bg-orange-600 px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-orange-500"
               href="{{ route('quiz-leads.index') }}">
                Vezi toate evaluările
            </a>
        </div>

        <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <article class="rounded-2xl border border-white/10 bg-gray-900 p-6">
                <p class="text-sm font-medium text-gray-400">Total evaluări</p>
                <p class="mt-3 text-4xl font-bold text-white">{{ $leadCount }}</p>
            </article>
            <article class="rounded-2xl border border-white/10 bg-gray-900 p-6">
                <p class="text-sm font-medium text-gray-400">Ultima activitate</p>
                <p class="mt-3 text-lg font-semibold text-white">
                    {{ $recentLeads->first()?->created_at?->format('d.m.Y H:i') ?? 'Nicio evaluare încă' }}
                </p>
            </article>
            <article class="rounded-2xl border border-white/10 bg-gray-900 p-6">
                <p class="text-sm font-medium text-gray-400">Alerte Telegram</p>
                @if (filled(config('services.telegram.bot_token')) && filled(config('services.telegram.chat_id')))
                    <p class="mt-3 text-lg font-semibold text-green-300">Configurate</p>
                @else
                    <p class="mt-3 text-sm leading-6 text-orange-200">Neconfigurate. Adaugă TELEGRAM_BOT_TOKEN și TELEGRAM_CHAT_ID în .env.</p>
                @endif
            </article>
        </div>

        <section aria-labelledby="recent-leads-heading">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h2 id="recent-leads-heading" class="text-xl font-bold text-white">Cele mai recente evaluări</h2>
                <a class="text-sm font-semibold text-orange-300 hover:text-orange-200" href="{{ route('quiz-leads.index') }}">
                    Deschide lista completă
                </a>
            </div>

            <div class="overflow-hidden rounded-2xl border border-white/10 bg-gray-900">
                @forelse ($recentLeads as $lead)
                    @php
                        $goalLabel = match ($lead->answers['goal'] ?? null) {
                            'weight_loss' => 'Slăbire și definire',
                            'muscle_gain' => 'Masă musculară',
                            'strength' => 'Forță',
                            'energy' => 'Energie și mobilitate',
                            default => 'Obiectiv nespecificat',
                        };
                        $sexLabel = match ($lead->sex) {
                            'female' => 'Femeie',
                            'male' => 'Bărbat',
                            default => 'Nespecificat',
                        };
                    @endphp
                    <a class="admin-recent-lead" href="{{ route('quiz-leads.index') }}#lead-{{ $lead->id }}">
                        <div class="admin-recent-lead__main">
                            <div class="admin-recent-lead__identity">
                                <h3 class="admin-recent-lead__name">{{ $lead->name }}</h3>
                                <p class="admin-recent-lead__profile">{{ $lead->age }} ani <span aria-hidden="true">·</span> {{ $sexLabel }}</p>
                            </div>
                            <span class="admin-recent-lead__goal">{{ $goalLabel }}</span>
                        </div>
                        <div class="admin-recent-lead__aside">
                            <span class="admin-recent-lead__contact-status {{ $lead->contacted_at ? 'admin-recent-lead__contact-status--done' : '' }}">
                                {{ $lead->contacted_at ? 'Contactat · ' . $lead->contacted_at->format('d.m H:i') : 'De contactat' }}
                            </span>
                            <div class="admin-recent-lead__time">
                                <time datetime="{{ $lead->created_at->toIso8601String() }}">{{ $lead->created_at->format('d.m.Y H:i') }}</time>
                                <span aria-hidden="true">→</span>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="px-5 py-8 text-center text-gray-400">Nu există evaluări înregistrate.</p>
                @endforelse
            </div>
        </section>
    </section>
</x-app-layout>
