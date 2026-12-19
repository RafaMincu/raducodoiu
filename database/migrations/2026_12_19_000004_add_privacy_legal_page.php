<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('legal_pages')->insert([
            'slug' => 'privacy',
            'content' => <<<'MARKDOWN'
## Cine prelucrează datele

Site-ul RaduCodoiu.ro și evaluarea de antrenament sunt administrate de Radu Codoiu. Pentru întrebări sau pentru a solicita ștergerea datelor, sună la [0742 604 057](tel:+40742604057).

Înainte de publicare, operatorul site-ului trebuie să completeze aici denumirea juridică și adresa poștală de contact, dacă activitatea este desfășurată printr-o societate sau altă formă juridică.

## Ce date colectăm și de ce

Dacă trimiți evaluarea, colectăm numele și numărul de telefon pentru a răspunde solicitării tale. Colectăm și răspunsurile la cele 10 întrebări despre obiective și antrenament, precum și vârsta. Înălțimea, greutatea și sexul sunt opționale. Folosim aceste informații numai pentru a înțelege solicitarea și a discuta o posibilă colaborare de coaching.

Pentru a putea relua o evaluare întreruptă în același tab, răspunsurile și câmpurile de profil (vârstă, înălțime, greutate și sex) sunt păstrate temporar în sesiunea tabului curent. Numele, telefonul și consimțământul nu sunt salvate în acest draft. Progresul se șterge după trimiterea reușită sau la încheierea sesiunii tabului.

Trimiterea evaluării este opțională. Formularul cere consimțământul înainte să transmită datele către server. Răspunsurile complete nu sunt trimise către WhatsApp sau Telegram, servicii de publicitate ori platforme de marketing.

Când sosește o evaluare, administratorul primește prin Telegram prenumele tău și un buton către evaluarea din panoul securizat. Numărul de telefon și răspunsurile complete nu sunt incluse în mesaj. Evaluarea completă rămâne în baza de date a site-ului și poate fi consultată doar în panoul securizat.

## Păstrare și securitate

Datele evaluării sunt păstrate în baza de date a site-ului, cu câmpurile personale și răspunsurile criptate la nivelul aplicației. Accesul la lista evaluărilor este limitat la contul autentificat al cărui e-mail este configurat de administratorul site-ului. Datele sunt programate pentru ștergere automată după 6 luni; ștergerea poate fi solicitată și mai devreme folosind numărul de contact de mai sus.

Infrastructura de găzduire procesează date tehnice pentru funcționarea site-ului. Pagina principală și evaluarea pot încărca fonturi Google Fonts, iar pagina principală folosește resurse de carusel de la jsDelivr; solicitările browserului către acești furnizori pot dezvălui date tehnice precum adresa IP și informații despre browser.

## Drepturile tale

Poți cere accesul la datele trimise, corectarea sau ștergerea lor și îți poți retrage consimțământul contactându-mă la numărul de telefon indicat. Retragerea nu afectează prelucrarea efectuată înainte de solicitare. Poți depune o plângere la autoritatea competentă pentru protecția datelor.

---

Această pagină descrie funcționarea actuală a site-ului. Operatorul trebuie să verifice și să completeze datele juridice de identificare înainte de utilizarea comercială.
MARKDOWN,
            'format' => 'markdown',
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function down(): void
    {
        DB::table('legal_pages')->where('slug', 'privacy')->delete();
    }
};
