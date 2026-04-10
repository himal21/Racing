<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TournamentController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\RaceResultController;
use App\Http\Controllers\LeaderboardController;

// ─── Public ───────────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('welcome');
})->name('home');

// ─── Authentication ───────────────────────────────────────────────────────────
Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register',[AuthController::class, 'register'])->name('register.post');
Route::post('/logout',  [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Authenticated Racer Routes ───────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');

    // Tournaments (view only)
    Route::get('/tournaments',      [TournamentController::class, 'index'])->name('tournaments.index');
    Route::get('/tournaments/{id}', [TournamentController::class, 'show'])->name('tournaments.show');

    // Leaderboards
    Route::get('/leaderboard/{tournament}', [LeaderboardController::class, 'index'])->name('leaderboard.index');

    // Teams
    Route::get('/teams',              [TeamController::class, 'index'])->name('teams.index');
    Route::get('/teams/create',       [TeamController::class, 'create'])->name('teams.create');
    Route::post('/teams',             [TeamController::class, 'store'])->name('teams.store');
    Route::get('/teams/{id}',         [TeamController::class, 'show'])->name('teams.show');

    // Tournament Registration
    Route::get('/register-tournament',   [RegistrationController::class, 'create'])->name('registrations.create');
    Route::post('/register-tournament',  [RegistrationController::class, 'store'])->name('registrations.store');
});

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

    // Tournament full CRUD
    Route::resource('tournaments', TournamentController::class)->except(['index', 'show']);

    // Teams management
    Route::delete('/teams/{id}', [TeamController::class, 'destroy'])->name('teams.destroy');

    // All registrations
    Route::get('/registrations',                          [RegistrationController::class, 'index'])->name('registrations.index');
    Route::patch('/registrations/{id}/status',            [RegistrationController::class, 'updateStatus'])->name('registrations.updateStatus');

    // Race Results management
    Route::get('/results/{tournament}',         [RaceResultController::class, 'index'])->name('results.index');
    Route::get('/results/{tournament}/create',  [RaceResultController::class, 'create'])->name('results.create');
    Route::post('/results',                     [RaceResultController::class, 'store'])->name('results.store');
});
