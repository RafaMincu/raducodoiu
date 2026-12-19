<?php

namespace Tests\Feature;

use App\Models\QuizLead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class QuizAssessmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'quiz.admin_email' => 'owner@example.test',
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '123456',
        ]);
        Http::preventStrayRequests();
    }

    public function test_quiz_page_and_legal_pages_are_available(): void
    {
        $home = $this->get(route('home'));
        $home
            ->assertOk()
            ->assertSee('Care este obiectivul tău?')
            ->assertSee('Sergiu')
            ->assertSee('testimonial-01-before.png')
            ->assertSee('testimonial-01-after.png')
            ->assertSee('Sergiu înainte de transformare, iulie 2026')
            ->assertSee('Sergiu după transformare, septembrie 2026')
            ->assertSee('Cristina Adam')
            ->assertSee('testimonial-02-before.jpeg')
            ->assertSee('testimonial-02-after.jpeg')
            ->assertSee('Cristina Adam înainte de transformare, cu -10 cm în talie')
            ->assertSee('Ahmet')
            ->assertSee('testimonial-03-before.jpeg')
            ->assertSee('testimonial-03-after.jpeg')
            ->assertSee('3-4 antrenamente pe săptămână')
            ->assertSee('Iernutan')
            ->assertSee('testimonial-04-before.jpeg')
            ->assertSee('testimonial-04-after.jpeg')
            ->assertSee('Campionatului Național de culturism și fitness')
            ->assertSee('Radu Codoiu · antrenor')
            ->assertSee('Citește povestea completă')
            ->assertSee('Preț comunicat la cerere')
            ->assertSee('Progres controlat')
            ->assertSee('Antrenament și alimentație susținute')
            ->assertSee('Mobilitate, echilibru')
            ->assertSee('Cum vrei să începem?')
            ->assertSee('Începe evaluarea gratuită')
            ->assertSee('Scrie-mi pe WhatsApp')
            ->assertSee('Deschide WhatsApp')
            ->assertSee('Rezervă sesiunea gratuită')
            ->assertSee('Întreabă despre Standard')
            ->assertSee('Cere detalii despre Personalizat')
            ->assertSee('href="https://wa.me/40742604057?text=', false)
            ->assertSee('data-card-count="4"', false)
            ->assertSee('data-has-overflow="false"', false)
            ->assertDontSee('data-testimonial-count', false)
            ->assertDontSee('Andrei M.')
            ->assertSee('data-goal="muscle_gain"', false)
            ->assertSee('data-quiz-url="'.route('quiz').'"', false)
            ->assertDontSee('Continuă evaluarea');

        $this->assertSame(
            8,
            substr_count($home->getContent(), 'loading="eager" decoding="async"')
        );
        $this->assertSame(
            4,
            substr_count($home->getContent(), 'href="https://wa.me/40742604057?text=')
        );

        $this->get(route('quiz'))
            ->assertOk()
            ->assertSee('1/10')
            ->assertSee(route('legal.privacy'))
            ->assertSee(route('legal.terms'))
            ->assertSee(route('legal.cookies'))
            ->assertSee('Bărbat')
            ->assertSee('Femeie')
            ->assertSee('Prefer să nu spun')
            ->assertSee('name="sex" value="prefer_not_to_say"', false)
            ->assertDontSee('<select name="sex"', false)
            ->assertSee('Sunt de acord ca datele mele să fie folosite pentru evaluare')
            ->assertSee('Apasă butonul de mai jos')
            ->assertSee('Numele tău')
            ->assertSee('name="phone"', false)
            ->assertDontSee('Revizuiește răspunsurile');

        $this->get(route('legal.privacy'))
            ->assertOk()
            ->assertSee('Politica de confidențialitate')
            ->assertSee('prenumele tău');
        $this->get(route('legal.terms'))->assertOk()->assertSee('Termeni de utilizare');
        $this->get(route('legal.cookies'))->assertOk()->assertSee('Politica de cookies');
    }

    public function test_consented_quiz_lead_is_stored_encrypted_and_can_be_read_by_the_admin(): void
    {
        $this->fakeTelegram();

        $this->postJson(route('quiz.store'), $this->validPayload())
            ->assertCreated()
            ->assertJsonPath('message', 'Mulțumesc! Răspunsurile tale au fost trimise. Te voi contacta după analiza evaluării.');

        $this->assertDatabaseCount('quiz_leads', 1);
        $storedName = DB::table('quiz_leads')->value('name');
        $this->assertNotSame('Ana Pop', $storedName);

        $lead = QuizLead::query()->firstOrFail();
        $this->assertSame('Ana Pop', $lead->name);
        $this->assertSame('0712345678', $lead->phone);
        $this->assertSame('muscle_gain', $lead->answers['goal']);

        $this->actingAs(User::factory()->create([
            'email' => 'owner@example.test',
            'email_verified_at' => now(),
        ]))
            ->get(route('quiz-leads.index', ['lead' => $lead->id]))
            ->assertOk()
            ->assertSee('Ana Pop')
            ->assertSee('0712345678')
            ->assertSee('Deschide WhatsApp')
            ->assertSee('href="https://wa.me/40712345678?text=', false)
            ->assertSee('id="lead-'.$lead->id.'"', false)
            ->assertSee('De contactat')
            ->assertSee('PROFIL FIZIC')
            ->assertSee('Femeie')
            ->assertSee('lead-visual__hair', false)
            ->assertSee('VÂRSTĂ')
            ->assertSee('32')
            ->assertSee('170')
            ->assertSee('68.5')
            ->assertSee('Masă musculară')
            ->assertSee('Sală · Cluj-Napoca')
            ->assertSee('8 / 10')
            ->assertSee('10 RĂSPUNSURI')
            ->assertSee("document.getElementById('lead-{$lead->id}')", false);
    }

    public function test_quiz_accepts_the_prefer_not_to_say_sex_choice(): void
    {
        $this->fakeTelegram();
        $payload = $this->validPayload();
        $payload['sex'] = 'prefer_not_to_say';

        $this->postJson(route('quiz.store'), $payload)->assertCreated();

        $this->assertSame('prefer_not_to_say', QuizLead::query()->firstOrFail()->sex);
    }

    public function test_admin_dashboard_shows_summary_and_recent_leads(): void
    {
        $this->fakeTelegram();
        $this->postJson(route('quiz.store'), $this->validPayload())->assertCreated();
        $lead = QuizLead::query()->firstOrFail();

        $this->actingAs(User::factory()->create([
            'email' => 'owner@example.test',
            'email_verified_at' => null,
        ]))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard admin')
            ->assertSee('Total evaluări')
            ->assertSee('Ana Pop')
            ->assertSee('32 ani')
            ->assertSee('Femeie')
            ->assertSee('Masă musculară')
            ->assertSee('De contactat')
            ->assertSee(route('quiz-leads.index'))
            ->assertDontSee('Editează Termeni și Cookies')
            ->assertSee(route('quiz-leads.index').'#lead-'.$lead->id, false);
    }

    public function test_admin_can_toggle_lead_contact_status_manually(): void
    {
        $this->fakeTelegram();
        $this->postJson(route('quiz.store'), $this->validPayload())->assertCreated();
        $lead = QuizLead::query()->firstOrFail();
        $admin = User::factory()->create(['email' => 'owner@example.test']);

        $this->assertNull($lead->contacted_at);
        $this->actingAs(User::factory()->create(['email' => 'other@example.test']))
            ->patch(route('quiz-leads.toggle-contacted', $lead))
            ->assertForbidden();
        $this->assertNull($lead->fresh()->contacted_at);

        $this->actingAs($admin)
            ->patch(route('quiz-leads.toggle-contacted', $lead))
            ->assertRedirect();

        $this->assertNotNull($lead->fresh()->contacted_at);

        $this->get(route('quiz-leads.index'))
            ->assertOk()
            ->assertSee('Contactat')
            ->assertSee('Marchează necontactat');

        $this->patch(route('quiz-leads.toggle-contacted', $lead))
            ->assertRedirect();

        $this->assertNull($lead->fresh()->contacted_at);
    }

    public function test_new_quiz_lead_sends_generic_telegram_alert_with_direct_link(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '123456',
        ]);
        $this->app['url']->forceRootUrl('https://raducodoiu.example');
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $response = $this->postJson(route('quiz.store'), $this->validPayload())->assertCreated();
        $leadId = $response->json('id');
        $leadUrl = route('quiz-leads.index', ['lead' => $leadId]) . '#lead-' . $leadId;
        $this->assertNotNull(QuizLead::query()->findOrFail($leadId)->telegram_link_sent_at);

        Http::assertSent(fn (ClientRequest $request): bool =>
            $request->method() === 'POST'
                && $request->url() === 'https://api.telegram.org/bottest-bot-token/sendMessage'
                && $request['chat_id'] === '123456'
                && $request['text'] === 'Ai primit o evaluare nouă de la Ana.'
                && $request['reply_markup']['inline_keyboard'][0][0]['text'] === 'Deschide evaluarea'
                && $request['reply_markup']['inline_keyboard'][0][0]['url'] === $leadUrl
                && !str_contains($request['text'], 'Ana Pop')
                && !str_contains($request['text'], '0712345678')
                && !str_contains($request['text'], 'muscle_gain')
        );

        $this->actingAs(User::factory()->create(['email' => 'owner@example.test']))
            ->get(route('quiz-leads.index'))
            ->assertOk()
            ->assertSee('Link Telegram trimis cu succes');
    }

    public function test_quiz_submission_sends_telegram_alert_without_localhost_button(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '123456',
        ]);
        $this->app['url']->forceRootUrl('http://localhost');
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);

        $this->postJson(route('quiz.store'), $this->validPayload())->assertCreated();
        $this->assertNull(QuizLead::query()->firstOrFail()->telegram_link_sent_at);

        Http::assertSent(fn (ClientRequest $request): bool =>
            $request->method() === 'POST'
                && $request['chat_id'] === '123456'
                && $request['text'] === 'Ai primit o evaluare nouă de la Ana.'
                && !isset($request['reply_markup'])
        );
    }

    public function test_quiz_submission_succeeds_if_telegram_rejects_the_alert(): void
    {
        config([
            'services.telegram.bot_token' => 'test-bot-token',
            'services.telegram.chat_id' => '123456',
        ]);
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => false], 500),
        ]);

        $this->postJson(route('quiz.store'), $this->validPayload())->assertCreated();

        $this->assertDatabaseCount('quiz_leads', 1);
        $this->assertNull(QuizLead::query()->firstOrFail()->telegram_link_sent_at);
    }

    public function test_quiz_submission_requires_consent_and_valid_answers(): void
    {
        $payload = $this->validPayload();
        unset($payload['consent']);
        $payload['answers']['goal'] = 'unlisted-value';

        $this->postJson(route('quiz.store'), $payload)
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['consent', 'answers.goal']);

        $this->assertDatabaseCount('quiz_leads', 0);
    }

    public function test_only_the_configured_admin_can_view_quiz_leads(): void
    {
        $otherUser = User::factory()->create(['email' => 'other@example.test']);

        $this->actingAs($otherUser)
            ->get(route('quiz-leads.index'))
            ->assertForbidden()
            ->assertSee('Contul conectat nu are permisiunea necesară pentru a accesa această zonă de administrare.');

        $this->actingAs($otherUser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create([
            'email' => 'owner@example.test',
            'email_verified_at' => null,
        ]))
            ->get(route('quiz-leads.index'))
            ->assertOk()
            ->assertSee('Evaluări primite')
            ->assertSee('Dashboard admin')
            ->assertDontSee('Editează Termeni și Cookies')
            ->assertDontSee('Înapoi la site');
    }

    public function test_lead_collection_stays_disabled_until_an_admin_account_is_configured(): void
    {
        config(['quiz.admin_email' => null]);

        $this->get(route('quiz'))
            ->assertOk()
            ->assertSee('Sună la 0742 604 057')
            ->assertDontSee('name="phone"', false);

        $this->postJson(route('quiz.store'), $this->validPayload())->assertServiceUnavailable();
        $this->assertDatabaseCount('quiz_leads', 0);
    }

    private function validPayload(): array
    {
        return [
            'name' => 'Ana Pop',
            'phone' => '0712345678',
            'age' => 32,
            'height_cm' => 170,
            'weight_kg' => 68.5,
            'sex' => 'female',
            'answers' => [
                'goal' => 'muscle_gain',
                'obstacle' => 'consistency',
                'support' => 'both',
                'location' => 'gym_cluj',
                'experience' => 'beginner',
                'coaching' => 'never',
                'availability' => 'three',
                'motivation' => '8',
                'start' => 'soon',
            ],
            'consent' => '1',
        ];
    }

    private function fakeTelegram(): void
    {
        Http::fake([
            'https://api.telegram.org/*' => Http::response(['ok' => true], 200),
        ]);
    }
}
