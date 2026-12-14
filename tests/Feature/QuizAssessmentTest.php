<?php

namespace Tests\Feature;

use App\Models\QuizLead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QuizAssessmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['quiz.admin_email' => 'owner@example.test']);
    }

    public function test_quiz_page_and_legal_pages_are_available(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Care este obiectivul tău?')
            ->assertSee('data-goal="muscle_gain"', false)
            ->assertSee('data-quiz-url="'.route('quiz').'"', false)
            ->assertDontSee('Continuă evaluarea');

        $this->get(route('quiz'))
            ->assertOk()
            ->assertSee('Pasul 1 din 10')
            ->assertSee(route('legal.privacy'))
            ->assertSee(route('legal.terms'))
            ->assertSee(route('legal.cookies'));

        $this->get(route('legal.privacy'))->assertOk()->assertSee('Politica de confidențialitate');
        $this->get(route('legal.terms'))->assertOk()->assertSee('Termeni de utilizare');
        $this->get(route('legal.cookies'))->assertOk()->assertSee('Politica de cookies');
    }

    public function test_consented_quiz_lead_is_stored_encrypted_and_can_be_read_by_the_admin(): void
    {
        $this->postJson(route('quiz.store'), $this->validPayload())
            ->assertCreated()
            ->assertJsonPath('message', 'Mulțumesc! Evaluarea ta a fost trimisă și te voi contacta în curând.');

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
            ->get(route('quiz-leads.index'))
            ->assertOk()
            ->assertSee('Ana Pop')
            ->assertSee('0712345678');
    }

    public function test_admin_dashboard_shows_summary_and_recent_leads(): void
    {
        $this->postJson(route('quiz.store'), $this->validPayload())->assertCreated();

        $this->actingAs(User::factory()->create([
            'email' => 'owner@example.test',
            'email_verified_at' => null,
        ]))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard admin')
            ->assertSee('Total evaluări')
            ->assertSee('Ana Pop')
            ->assertSee(route('quiz-leads.index'));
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
            ->assertSee('Contul conectat nu are permisiunea necesară pentru a vedea evaluările.');

        $this->actingAs($otherUser)
            ->get(route('admin.dashboard'))
            ->assertForbidden();

        $this->actingAs(User::factory()->create([
            'email' => 'owner@example.test',
            'email_verified_at' => null,
        ]))
            ->get(route('quiz-leads.index'))
            ->assertOk()
            ->assertSee('Evaluări primite');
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
}
