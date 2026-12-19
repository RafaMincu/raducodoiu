<x-app-layout>
    <section class="mx-auto max-w-4xl px-6 py-12 md:py-16">
        <p class="text-sm font-semibold uppercase tracking-[0.18em] text-orange-400">Informații legale</p>
        <h1 class="mt-3 text-3xl font-bold text-white md:text-4xl">Politica de cookies</h1>
        <p class="mt-4 text-sm text-gray-400">Ultima actualizare: {{ date('d.m.Y') }}</p>

        <div class="mt-10 space-y-8 text-base leading-7 text-gray-300">
            <section>
                <h2 class="text-xl font-semibold text-white">Cookie-uri necesare</h2>
                <p class="mt-3">Formularele și funcțiile Laravel pot folosi cookie-uri tehnice de sesiune și de protecție CSRF pentru securitate și funcționare. Acestea nu sunt folosite pentru publicitate sau analiză de marketing.</p>
            </section>
            <section>
                <h2 class="text-xl font-semibold text-white">Stocare în browser</h2>
                <p class="mt-3">Playerul audio de pe pagina principală folosește stocarea locală a browserului pentru a ține minte preferința de redare și poziția melodiei. Evaluarea păstrează temporar răspunsurile și câmpurile de profil în sesiunea tabului curent, ca să poți reveni la progres; draftul se șterge după trimiterea reușită sau la încheierea sesiunii tabului. Numele, telefonul și consimțământul nu sunt salvate în draft. Acesta nu folosește cookie-uri sau stocare persistentă în browser.</p>
            </section>
            <section>
                <h2 class="text-xl font-semibold text-white">Resurse externe</h2>
                <p class="mt-3">Site-ul poate încărca fonturi de la Google Fonts și, pe pagina principală, resurse de carusel de la jsDelivr. Acestea sunt solicitări către terți, nu cookie-uri publicitare setate de acest site; furnizorii pot primi date tehnice ale solicitării.</p>
            </section>
            <section>
                <h2 class="text-xl font-semibold text-white">Controlul cookie-urilor</h2>
                <p class="mt-3">Poți șterge sau bloca cookie-urile din setările browserului. Blocarea cookie-urilor tehnice poate împiedica funcționarea formularelor ori a sesiunii de autentificare.</p>
            </section>
        </div>
    </section>
</x-app-layout>
