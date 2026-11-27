<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AppRecruitController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public job board (navbar + footer) ──────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/vagas', [JobController::class, 'index'])->name('jobs');
Route::get('/vagas/{slug}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/empresas', [SiteController::class, 'companies'])->name('companies');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/esqueci-senha', [AuthController::class, 'showForgotPassword'])->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (recruiter — auth-gated, mock) ──────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/vagas', [AppRecruitController::class, 'jobs'])->name('app.jobs');
    Route::get('/app/vagas/{id}', [AppRecruitController::class, 'pipeline'])->whereNumber('id')->name('app.pipeline');
    Route::get('/app/candidatos', [AppRecruitController::class, 'candidates'])->name('app.candidates');
    Route::get('/app/empresas', [AppRecruitController::class, 'companies'])->name('app.companies');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
