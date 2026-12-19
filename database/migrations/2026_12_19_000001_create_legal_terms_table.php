<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_terms', function (Blueprint $table) {
            $table->id();
            $table->longText('markdown');
            $table->timestamps();
        });

        DB::table('legal_terms')->insert([
            'markdown' => <<<'MARKDOWN'
## Despre site și serviciile prezentate

Site-ul prezintă activitatea lui Radu Codoiu ca antrenor personal în Cluj-Napoca și online, precum și opțiunile de antrenament, ghidare nutrițională și colaborare. Informațiile de pe site te ajută să afli despre servicii și să iei legătura cu antrenorul.

## Planuri, prețuri și programări

La data consultării, pagina Planuri descrie următoarele opțiuni:

- **Start:** o sesiune gratuită de încercare de 60 de minute.
- **Standard:** 5 antrenamente pe săptămână, planuri personalizate și consult nutrițional lunar; prețul afișat este 600 lei pe lună.
- **Personalizat:** antrenamente nelimitate, lucru 1:1 cu antrenorul și un plan nutrițional personalizat; prețul se comunică la cerere.

Descrierile și prețurile pot fi actualizate. Disponibilitatea, programul și detaliile aplicabile colaborării se confirmă direct înainte de începerea acesteia.

Butoanele de contact deschid o conversație pe WhatsApp sau o aplicație de telefonie ori hărți. Completarea evaluării sau trimiterea unui mesaj nu rezervă automat o sesiune și nu creează, prin ea însăși, o colaborare. Programarea și condițiile serviciului se stabilesc separat, direct cu antrenorul.

## Evaluarea de antrenament

Evaluarea conține întrebări despre obiective, experiență și disponibilitate și poate afișa o recomandare orientativă pe baza răspunsurilor tale. Nu este un diagnostic, un consult medical, un plan medical de alimentație sau o promisiune de rezultat. Trimiterea formularului este opțională și nu garantează acceptarea unei solicitări ori disponibilitatea unui loc.

## Sănătate, siguranță și rezultate

Antrenamentele și informațiile despre alimentație nu înlocuiesc evaluarea sau recomandările unui medic ori ale altui profesionist medical. Dacă ai o afecțiune, dureri, o accidentare, ești însărcinată sau ai alte preocupări medicale, cere sfatul unui profesionist medical înainte să începi ori să modifici un program de exerciții sau alimentație.

Fotografiile, testimonialele și exemplele de progres prezentate pe site descriu experiențe individuale. Rezultatele depind de mai mulți factori și pot varia; exemplele nu garantează rezultate similare.

## Conținutul site-ului

Textele, fotografiile, elementele grafice și materialele de prezentare sunt incluse pentru informarea vizitatorilor. Nu le copia, republica sau folosi în scop comercial fără acordul titularului drepturilor, cu excepția utilizărilor permise de lege. Unele linkuri și servicii aparțin unor terți și sunt supuse propriilor condiții.

## Folosirea site-ului și datele trimise

Folosește site-ul în mod legal, furnizează informații corecte și trimite doar date pe care ai dreptul să le comunici. Nu încerca să accesezi fără autorizare conturi, sisteme sau date și nu perturba funcționarea site-ului.

Datele trimise prin evaluare și modul în care sunt prelucrate sunt descrise în [Politica de confidențialitate](/confidentialitate) și [Politica de cookies](/cookies).
MARKDOWN,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_terms');
    }
};
