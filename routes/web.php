<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ── Accueil ──────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('accueil');
})->name('accueil');

Route::get('/dashboard', function () {
    return redirect()->route('demandes.index');
})->middleware(['auth', 'verified'])->name('dashboard');

// ── Routes Breeze (profil) ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Routes protégées ──────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/agents/create', [AgentController::class, 'create'])->name('agents.create');
    Route::post('/agents', [AgentController::class, 'store'])->name('agents.store');

    Route::get('/demandes/stats', [DemandeController::class, 'stats'])->name('demandes.stats');
    Route::get('/demandes/{demande}/recepisse', [DemandeController::class, 'recepisse'])->name('demandes.recepisse');
    Route::get('/demandes/{demande}/cni', [DemandeController::class, 'cni'])->name('demandes.cni');
    Route::resource('demandes', DemandeController::class);
});

Route::get('/users', [UserController::class, 'index'])->name('users.index');
Route::patch('/users/{user}/role', [UserController::class, 'changerRole'])->name('users.role');
Route::patch('/users/{user}/actif', [UserController::class, 'toggleActif'])->name('users.actif');

require __DIR__.'/auth.php';