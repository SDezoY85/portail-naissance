<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Demande;

/*
|--------------------------------------------------------------------------
| Routes Web – Portail National État Civil
|--------------------------------------------------------------------------
*/

// ── Accueil ──────────────────────────────────────────────────────────────
Route::get('/', function () {
    return view('accueil');
})->name('accueil');


// ── Formulaire nouvelle demande ───────────────────────────────────────────
Route::get('/demande/nouvelle', function () {
    return view('demande.nouvelle');
})->name('demande.nouvelle');


// ── Traitement du formulaire ──────────────────────────────────────────────
Route::post('/demande', function () {
    $validated = request()->validate([
        'motif_demande'      => 'required|in:etudes,mariage,passport',
        'nom'                => 'required|string|max:50|min:2',
        'prenom'             => 'required|string|max:50|min:2',
        'date_naissance'     => 'required|date|before:today',
        'lieu_naissance'     => 'required|string|max:100|min:2',
        'numero_telephone'   => 'required|string|min:10|max:10',
    ]);
    
    Demande::create($validated);
    
    return redirect()
        ->route('demande.nouvelle')
        ->with('succes', 'Votre demande a bien été enregistrée et est en attente de traitement.');
}); //->name('demande.store');


// ── Liste / suivi des demandes ────────────────────────────────────────────
Route::get('/demandes', function () {
    $demandes = Demande::orderBy('created_at', 'desc')->get();
    return view('demandes', compact('demandes'));   
})->name('demandes.index');


// ── Recherche de demandes ────────────────────────────────────────────
Route::get('/demandes-liste', function (Request $request) {
    $search = $request->input('search');
    $statut = $request->input('statut');
    // On initialise le constructeur de requête
    $query = Demande::query();
    // Conditions de recherche textuelle (Nom ou Prénom)
    if (!empty($search)) {
        // On regroupe le "OR" dans une sous-requête fermée (équivalent des parenthèses en SQL)
        $query->where(function ($q) use ($search) {
            $q->where('nom', 'LIKE', '%' . $search . '%')
              ->orWhere('prenom', 'LIKE', '%' . $search . '%');
        });
    }
    // Condition de filtrage par statut
    if (!empty($statut)) {
        $query->where('statut', $statut);
    }
    // 2. On applique le tri ET on extrait les données réelles de la BDD avec get()
    $demandes = $query->orderBy('created_at', 'desc')->get();
    // 3. On retourne le bon fichier Blade (ex: resources/views/demandes.blade.php)
    return view('demande.liste', ['demandes' => $demandes]);
    // return view('demandes', compact('demandes'));   
})->name('demandes.liste');
