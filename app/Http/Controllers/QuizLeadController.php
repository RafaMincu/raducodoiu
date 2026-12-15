<?php

namespace App\Http\Controllers;

use App\Models\QuizLead;
use App\Services\TelegramNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuizLeadController extends Controller
{
    public function store(Request $request, TelegramNotifier $telegramNotifier): JsonResponse
    {
        abort_unless(config('quiz.admin_email'), 503, 'Evaluarea nu este momentan configurată pentru primirea cererilor.');

        $validator = Validator::make($request->all(), [
            'website' => ['prohibited'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'min:7', 'max:25', 'regex:/^[0-9+()\s.-]+$/'],
            'age' => ['required', 'integer', 'min:18', 'max:100'],
            'height_cm' => ['nullable', 'integer', 'min:120', 'max:230'],
            'weight_kg' => ['nullable', 'numeric', 'min:30', 'max:300'],
            'sex' => ['nullable', Rule::in(['female', 'male', 'prefer_not_to_say'])],
            'answers' => ['required', 'array:goal,obstacle,support,location,experience,coaching,availability,motivation,start'],
            'answers.goal' => ['required', Rule::in(['weight_loss', 'muscle_gain', 'strength', 'energy'])],
            'answers.obstacle' => ['required', Rule::in(['consistency', 'no_plan', 'plateau', 'nutrition'])],
            'answers.support' => ['required', Rule::in(['training_plan', 'nutrition', 'accountability', 'both'])],
            'answers.location' => ['required', Rule::in(['gym_cluj', 'online', 'mixed', 'undecided'])],
            'answers.experience' => ['required', Rule::in(['beginner', 'returning', 'intermediate', 'advanced'])],
            'answers.coaching' => ['required', Rule::in(['never', 'positive', 'not_a_fit'])],
            'answers.availability' => ['required', Rule::in(['one_two', 'three', 'four_plus'])],
            'answers.motivation' => ['required', Rule::in(array_map('strval', range(1, 10)))],
            'answers.start' => ['required', Rule::in(['now', 'soon', 'exploring'])],
            'consent' => ['accepted'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Verifică datele completate și încearcă din nou.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $lead = QuizLead::create([
            'name' => trim($data['name']),
            'phone' => trim($data['phone']),
            'age' => $data['age'],
            'height_cm' => $data['height_cm'] ?? null,
            'weight_kg' => $data['weight_kg'] ?? null,
            'sex' => $data['sex'] ?? null,
            'answers' => $data['answers'],
            'consent_at' => now(),
            'delete_after' => now()->addMonths(config('quiz.retention_months')),
        ]);

        $nameParts = preg_split('/\s+/u', trim($lead->name), 2);
        $firstName = is_array($nameParts) ? $nameParts[0] : $lead->name;
        if ($telegramNotifier->sendNewLeadAlert($lead->id, $firstName)) {
            $lead->telegram_link_sent_at = now();
            $lead->save();
        }

        return response()->json([
            'message' => 'Mulțumesc! Evaluarea ta a fost trimisă și te voi contacta în curând.',
            'id' => $lead->id,
        ], 201);
    }

    public function index(Request $request): View
    {
        $this->authorizeAdmin($request);

        $this->deleteExpiredLeads();

        return view('admin.quiz-leads', [
            'leads' => QuizLead::query()->latest()->paginate(25),
        ]);
    }

    public function dashboard(Request $request): View
    {
        $this->authorizeAdmin($request);
        $this->deleteExpiredLeads();

        return view('admin.dashboard', [
            'leadCount' => QuizLead::query()->count(),
            'recentLeads' => QuizLead::query()
                ->latest()
                ->limit(5)
                ->get(['id', 'name', 'age', 'sex', 'answers', 'contacted_at', 'created_at']),
        ]);
    }

    public function toggleContacted(Request $request, QuizLead $quizLead): RedirectResponse
    {
        $this->authorizeAdmin($request);

        $wasContacted = $quizLead->contacted_at !== null;
        $quizLead->contacted_at = $wasContacted ? null : now();
        $quizLead->save();

        $status = $wasContacted
            ? 'Evaluarea a fost marcată ca necontactată.'
            : 'Evaluarea a fost marcată ca contactată.';

        return back()->with('status', $status);
    }

    public function destroy(Request $request, QuizLead $quizLead): RedirectResponse
    {
        $this->authorizeAdmin($request);
        $quizLead->delete();

        return to_route('quiz-leads.index')->with('status', 'Evaluarea a fost ștearsă.');
    }

    private function deleteExpiredLeads(): void
    {
        QuizLead::query()->where('delete_after', '<=', now())->delete();
    }

    private function authorizeAdmin(Request $request): void
    {
        $adminEmail = config('quiz.admin_email');
        $user = $request->user();

        abort_unless(
            $adminEmail
                && $user
                && hash_equals(mb_strtolower($adminEmail), mb_strtolower($user->email)),
            403
        );
    }
}
