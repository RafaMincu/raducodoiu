<footer class="py-12 px-6 border-t border-white/10">
  <div class="max-w-7xl mx-auto flex flex-col items-center justify-between gap-5 text-gray-400 text-sm md:flex-row">
    <p>© {{ date('Y') }} RaduCodoiu.ro. Toate drepturile rezervate.</p>
    <nav class="flex flex-wrap justify-center gap-x-5 gap-y-2" aria-label="Informații legale">
      <a class="hover:text-white" href="{{ route('legal.privacy') }}">Confidențialitate</a>
      <a class="hover:text-white" href="{{ route('legal.terms') }}">Termeni</a>
      <a class="hover:text-white" href="{{ route('legal.cookies') }}">Cookies</a>
    </nav>
  </div>
</footer>
