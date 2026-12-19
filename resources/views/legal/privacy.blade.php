<x-app-layout>
    <section class="mx-auto max-w-4xl px-6 py-12 md:py-16"
        x-data="{ editing: {{ $errors->has('content') ? 'true' : 'false' }} }">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-400">Informații legale</p>
                <h1 class="mt-3 text-3xl font-bold text-white md:text-4xl">Politica de confidențialitate</h1>
            </div>
            @include('legal.partials.edit-page-link', ['pageSlug' => 'privacy', 'pageTitle' => 'politica de confidențialitate'])
        </div>
        <p class="mt-4 text-sm text-gray-400">Ultima actualizare: {{ $updatedAt->format('d.m.Y') }}</p>

        @if (session('status') && auth()->user()?->isAdmin())
            <p class="mt-6 rounded-xl border border-green-500/25 bg-green-500/10 px-4 py-3 text-sm text-green-200" role="status">
                {{ session('status') }}
            </p>
        @endif

        @include('legal.partials.inline-editor', ['pageSlug' => 'privacy', 'pageTitle' => 'politica de confidențialitate'])
    </section>
</x-app-layout>
