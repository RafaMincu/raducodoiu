<x-app-layout>
    <section class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-400">RaduCodoiu</p>
                <h1 class="mt-2 text-3xl font-bold text-white">Evaluări primite</h1>
            </div>
            <div class="flex flex-wrap gap-4">
                <a class="text-sm font-semibold text-orange-300 hover:text-orange-200" href="{{ route('admin.dashboard') }}">Dashboard admin</a>
                <a class="text-sm font-semibold text-orange-300 hover:text-orange-200" href="{{ route('home') }}">Înapoi la site</a>
            </div>
        </div>

        @if (session('status'))
            <p class="mb-5 rounded-xl border border-green-500/30 bg-green-500/10 px-4 py-3 text-sm text-green-200" role="status">{{ session('status') }}</p>
        @endif

        <div class="space-y-4">
            @forelse ($leads as $lead)
                <article class="rounded-2xl border border-white/10 bg-gray-900 p-5 md:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-white">{{ $lead->name }}</h2>
                            <p class="mt-1 text-sm text-gray-300"><a href="tel:{{ $lead->phone }}" class="underline decoration-white/30 underline-offset-4">{{ $lead->phone }}</a></p>
                            <p class="mt-2 text-xs text-gray-500">Primită {{ $lead->created_at->format('d.m.Y H:i') }} · se șterge după {{ $lead->delete_after->format('d.m.Y') }}</p>
                        </div>
                        <form method="post" action="{{ route('quiz-leads.destroy', $lead) }}" onsubmit="return confirm('Ștergi această evaluare?');">
                            @csrf
                            @method('delete')
                            <button class="rounded-full border border-red-400/30 px-4 py-2 text-sm text-red-200 hover:bg-red-400/10" type="submit">Șterge datele</button>
                        </form>
                    </div>
                    <dl class="mt-5 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
                        <div><dt class="text-gray-500">Vârstă</dt><dd class="mt-1 text-gray-200">{{ $lead->age }}</dd></div>
                        <div><dt class="text-gray-500">Înălțime</dt><dd class="mt-1 text-gray-200">{{ $lead->height_cm ? $lead->height_cm . ' cm' : 'Neprecizată' }}</dd></div>
                        <div><dt class="text-gray-500">Greutate</dt><dd class="mt-1 text-gray-200">{{ $lead->weight_kg ? $lead->weight_kg . ' kg' : 'Neprecizată' }}</dd></div>
                        <div><dt class="text-gray-500">Sex</dt><dd class="mt-1 text-gray-200">{{ match ($lead->sex) { 'female' => 'Femeie', 'male' => 'Bărbat', default => 'Neprecizat' } }}</dd></div>
                        @foreach ($lead->answers as $key => $answer)
                            <div><dt class="text-gray-500">{{ ucfirst($key) }}</dt><dd class="mt-1 break-words text-gray-200">{{ str_replace('_', ' ', $answer) }}</dd></div>
                        @endforeach
                    </dl>
                </article>
            @empty
                <p class="rounded-2xl border border-white/10 bg-gray-900 px-5 py-8 text-center text-gray-400">Nu există evaluări noi.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $leads->links() }}</div>
    </section>
</x-app-layout>
