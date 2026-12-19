<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $terms = DB::table('legal_terms')->first();

        if (! $terms) {
            throw new RuntimeException('The initial legal terms content is missing.');
        }

        Schema::create('legal_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->longText('markdown');
            $table->timestamps();
        });

        $now = now();

        DB::table('legal_pages')->insert([
            [
                'slug' => 'terms',
                'markdown' => $terms->markdown,
                'created_at' => $terms->created_at,
                'updated_at' => $terms->updated_at,
            ],
            [
                'slug' => 'cookies',
                'markdown' => <<<'MARKDOWN'
## Cookie-uri necesare

Formularele și funcțiile Laravel pot folosi cookie-uri tehnice de sesiune și de protecție CSRF pentru securitate și funcționare. Acestea nu sunt folosite pentru publicitate sau analiză de marketing.

## Stocare în browser

Playerul audio de pe pagina principală folosește stocarea locală a browserului pentru a ține minte preferința de redare și poziția melodiei. Evaluarea păstrează temporar răspunsurile și câmpurile de profil în sesiunea tabului curent, ca să poți reveni la progres; draftul se șterge după trimiterea reușită sau la încheierea sesiunii tabului. Numele, telefonul și consimțământul nu sunt salvate în draft. Acesta nu folosește cookie-uri sau stocare persistentă în browser.

## Resurse externe

Site-ul poate încărca fonturi de la Google Fonts și, pe pagina principală, resurse de carusel de la jsDelivr. Acestea sunt solicitări către terți, nu cookie-uri publicitare setate de acest site; furnizorii pot primi date tehnice ale solicitării.

## Controlul cookie-urilor

Poți șterge sau bloca cookie-urile din setările browserului. Blocarea cookie-urilor tehnice poate împiedica funcționarea formularelor ori a sesiunii de autentificare.
MARKDOWN,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

        Schema::drop('legal_terms');
    }

    public function down(): void
    {
        $terms = DB::table('legal_pages')->where('slug', 'terms')->first();

        Schema::create('legal_terms', function (Blueprint $table) {
            $table->id();
            $table->longText('markdown');
            $table->timestamps();
        });

        if ($terms) {
            DB::table('legal_terms')->insert([
                'markdown' => $terms->markdown,
                'created_at' => $terms->created_at,
                'updated_at' => $terms->updated_at,
            ]);
        }

        Schema::dropIfExists('legal_pages');
    }
};
