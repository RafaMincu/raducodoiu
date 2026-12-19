<x-app-layout>
    <section class="mx-auto max-w-4xl px-6 py-12 md:py-16"
        x-data="{ editing: {{ $errors->has('content') ? 'true' : 'false' }} }">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-400">Informații legale</p>
                <h1 class="mt-3 text-3xl font-bold text-white md:text-4xl">Termeni de utilizare</h1>
            </div>
            @include('legal.partials.edit-page-link', ['pageSlug' => 'terms', 'pageTitle' => 'termenii'])
        </div>
        <p class="mt-4 text-sm text-gray-400">Ultima actualizare: {{ $updatedAt->format('d.m.Y') }}</p>

        @if (session('status') && auth()->user()?->isAdmin())
            <p class="mt-6 rounded-xl border border-green-500/25 bg-green-500/10 px-4 py-3 text-sm text-green-200" role="status">
                {{ session('status') }}
            </p>
        @endif

        @include('legal.partials.inline-editor', ['pageSlug' => 'terms', 'pageTitle' => 'termenii'])

        <p class="mt-8 border-t border-white/10 pt-6 text-sm text-gray-400" x-show="!editing">
            Pentru întrebări despre site sau serviciile prezentate, contactează-mă la
            <a class="text-orange-300 underline underline-offset-4" href="tel:+40742604057">0742 604 057</a>.
        </p>
    </section>
</x-app-layout>
