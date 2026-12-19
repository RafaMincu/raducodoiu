<footer class="py-8 px-6 border-t border-white/10">
  <div class="max-w-7xl mx-auto">
    <div class="grid items-center gap-5 text-gray-400 text-sm md:grid-cols-[1fr_auto_1fr]">
      <p class="text-center md:text-left">© {{ date('Y') }} RaduCodoiu.ro. Toate drepturile rezervate.</p>
      <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-3" aria-label="Informații legale">
        <a class="hover:text-white" href="{{ route('legal.privacy') }}">Confidențialitate</a>
        <a class="hover:text-white" href="{{ route('legal.terms') }}">Termeni</a>
        <a class="hover:text-white" href="{{ route('legal.cookies') }}">Cookies</a>
      </nav>
      <nav class="flex items-center justify-center gap-3 md:justify-end" aria-label="Rețele sociale">
        <a class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 text-gray-400 transition-colors hover:border-orange-500/50 hover:text-orange-400"
          href="https://www.facebook.com/radu.codoiu"
          target="_blank" rel="noopener noreferrer" aria-label="Facebook Radu Codoiu">
          <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
          </svg>
        </a>
        <a class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/10 text-gray-400 transition-colors hover:border-orange-500/50 hover:text-orange-400"
          href="https://www.instagram.com/codoiu"
          target="_blank" rel="noopener noreferrer" aria-label="Instagram Radu Codoiu">
          <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
            stroke-linejoin="round" aria-hidden="true">
            <rect width="20" height="20" x="2" y="2" rx="5" ry="5" />
            <circle cx="12" cy="12" r="5" />
            <circle cx="17.5" cy="6.5" r="1.5" />
          </svg>
        </a>
      </nav>
    </div>
    <nav class="mt-3 flex flex-wrap justify-center gap-x-5 gap-y-1 text-[11px] text-gray-500" aria-label="Protecția consumatorilor">
      <a class="hover:text-gray-300" href="https://anpc.ro/" target="_blank" rel="noopener noreferrer">ANPC</a>
      <a class="hover:text-gray-300" href="https://reclamatiisal.anpc.ro/" target="_blank" rel="noopener noreferrer">Soluționarea Alternativă a Litigiilor (SAL)</a>
    </nav>
  </div>
</footer>
