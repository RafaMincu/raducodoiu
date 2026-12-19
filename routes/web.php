<?php

use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QuizLeadController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/evaluare', function () {
    return view('quiz', ['canSubmitLead' => filled(config('quiz.admin_email'))]);
})->name('quiz');
Route::post('/evaluare', [QuizLeadController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('quiz.store');

Route::get('/confidentialitate', [LegalPageController::class, 'privacy'])->name('legal.privacy');
Route::get('/termeni', [LegalPageController::class, 'terms'])->name('legal.terms');
Route::get('/cookies', [LegalPageController::class, 'cookies'])->name('legal.cookies');

Route::middleware(['auth', EnsureAdmin::class])->group(function () {
    Route::get('/admin', [QuizLeadController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/evaluari', [QuizLeadController::class, 'index'])->name('quiz-leads.index');
    Route::patch('/admin/evaluari/{quizLead}/contact-status', [QuizLeadController::class, 'toggleContacted'])->name('quiz-leads.toggle-contacted');
    Route::delete('/admin/evaluari/{quizLead}', [QuizLeadController::class, 'destroy'])->name('quiz-leads.destroy');
    Route::put('/admin/pagini/{page}', [LegalPageController::class, 'update'])
        ->whereIn('page', ['terms', 'cookies', 'privacy'])
        ->name('admin.legal-pages.update');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
