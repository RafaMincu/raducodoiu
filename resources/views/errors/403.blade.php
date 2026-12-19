<x-guest-layout>
    <p class="mb-3 text-sm font-semibold uppercase tracking-[0.18em] text-orange-400">403 · Acces restricționat</p>
    <h1 class="text-3xl font-bold text-white">Nu ai acces la această pagină</h1>
    <p class="mt-4 text-sm leading-6 text-gray-300">
        Contul conectat nu are permisiunea necesară pentru a accesa această zonă de administrare. Dacă ești administrator, conectează-te cu contul autorizat.
    </p>

    <div class="mt-6 flex flex-wrap items-center gap-4">
        <a class="inline-flex min-h-11 items-center justify-center rounded-full bg-orange-600 px-6 py-3 font-semibold text-white transition-colors hover:bg-orange-500"
           href="{{ route('home') }}">
            Înapoi la site
        </a>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="min-h-11 rounded-full px-4 py-3 text-sm font-semibold text-orange-300 underline underline-offset-4 hover:text-orange-200" type="submit">
                    Schimbă contul
                </button>
            </form>
        @endauth
    </div>
</x-guest-layout>
