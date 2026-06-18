<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DemandeController extends Controller
{
    // Liste des demandes (avec recherche + filtre)
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Demande::orderBy('created_at', 'desc');

        if ($user->estCitoyen()) {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('nom', 'LIKE', '%' . $request->search . '%')
                ->orWhere('prenom', 'LIKE', '%' . $request->search . '%');
            });
        }

        if ($request->filled('statut')) {
            $query->where('statut', $request->statut);
        }

        $demandes = $query->paginate(5);

        $stats = [
            'total'      => Demande::when($user->estCitoyen(), fn($q) => $q->where('user_id', $user->id))->count(),
            'en_attente' => Demande::when($user->estCitoyen(), fn($q) => $q->where('user_id', $user->id))->where('statut', 'En attente')->count(),
            'en_cours'   => Demande::when($user->estCitoyen(), fn($q) => $q->where('user_id', $user->id))->where('statut', 'En cours')->count(),
            'validee'    => Demande::when($user->estCitoyen(), fn($q) => $q->where('user_id', $user->id))->where('statut', 'Validée')->count(),
            'rejetee'    => Demande::when($user->estCitoyen(), fn($q) => $q->where('user_id', $user->id))->where('statut', 'Rejetée')->count(),
        ];

        return view('demandes.index', compact('demandes', 'stats'));
    }    

    // Formulaire nouvelle demande
    public function create()
    {
        return view('demandes.nouvelle');
    }

    // Enregistrer la demande
    public function store(Request $request)
    {
        $valide = $request->validate([
            'nom'              => 'required|string|max:50',
            'prenom'           => 'required|string|max:50',
            'lieu_naissance'   => 'required|string|max:100',
            'date_naissance'   => 'required|date|before:today',
            'numero_telephone' => 'required|digits:10',
            'motif_demande'    => 'required|in:etudes,mariage,passport',
            'cni'              => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ], [
            'numero_telephone.digits' => 'Le téléphone doit contenir exactement 10 chiffres, sans espaces.',
            'date_naissance.before'   => 'La date de naissance doit être antérieure à aujourd\'hui.',
            'cni.required'            => 'La copie de votre CNI est obligatoire.',
            'cni.mimes'               => 'Le fichier doit être au format JPG, PNG ou PDF.',
            'cni.max'                 => 'Le fichier ne doit pas dépasser 2 Mo.',
        ]);

        $chemin = $request->file('cni')->store('cni', 'public');
        $valide['cni_path'] = $chemin;
        $valide['user_id'] = $request->user()->id;
        unset($valide['cni']);

        Demande::create($valide);

        return redirect()->route('demandes.index')
            ->with('succes', 'Demande enregistrée avec succès.');
    }   

    // Détail d'une demande
    public function show(Demande $demande)
    {
        return view('demandes.show', compact('demande'));
    }

    // Formulaire modification statut
    public function edit(Request $request, Demande $demande)
    {
        if ($request->user()->estCitoyen()) {
            abort(403, 'Seul un agent peut modifier une demande.');
        }

        if (in_array($demande->statut, ['Validée', 'Rejetée'])) {
            return redirect()->route('demandes.show', $demande)
                ->with('error', 'Cette demande est clôturée et ne peut plus être modifiée.');
        }

        return view('demandes.edit', compact('demande'));
    }

    // Enregistrer la modification
    public function update(Request $request, Demande $demande)
    {
        if ($request->user()->estCitoyen()) {
            abort(403, 'Seul un agent peut modifier une demande.');
        }

        if (in_array($demande->statut, ['Validée', 'Rejetée'])) {
            return redirect()->route('demandes.show', $demande)
                ->with('error', 'Cette demande est clôturée et ne peut plus être modifiée.');
        }

        $request->validate([
            'statut' => 'required|in:En attente,En cours,Validée,Rejetée',
        ]);

        $demande->update(['statut' => $request->statut]);

        return redirect()->route('demandes.show', $demande)
            ->with('succes', 'Statut mis à jour.');
    }

    // Supprimer une demande
    public function destroy(Request $request, Demande $demande)
    {
        if ($request->user()->estCitoyen()) {
            abort(403, 'Seul un agent peut supprimer une demande.');
        }
        $demande->delete();
        return redirect()->route('demandes.index')->with('succes', 'Demande supprimée.');
    }

    public function stats()
    {
        $stats = [
            'total'      => Demande::count(),
            'en_attente' => Demande::where('statut', 'En attente')->count(),
            'en_cours'   => Demande::where('statut', 'En cours')->count(),
            'validee'    => Demande::where('statut', 'Validée')->count(),
            'rejetee'    => Demande::where('statut', 'Rejetée')->count(),
        ];
        return view('demandes.stats', compact('stats'));
    }

    public function recepisse(Request $request, Demande $demande)
    {
        if ($demande->statut !== 'Validée') {
            abort(404, 'Le récépissé est disponible uniquement pour les demandes validées.');
        }

        $user = $request->user();
        if ($user->estCitoyen() && $demande->user_id !== $user->id) {
            abort(403);
        }

        $pdf = Pdf::loadView('demandes.recepisse-pdf', compact('demande'));

        return $pdf->download('recepisse-DEM-' . str_pad($demande->id, 6, '0', STR_PAD_LEFT) . '.pdf');
    }

    public function cni(Request $request, Demande $demande)
    {
        $user = $request->user();

        if ($user->estCitoyen() && $demande->user_id !== $user->id) {
            abort(403, 'Accès non autorisé.');
        }

        // Vérifier que la CNI existe bien
        if (!$demande->cni_path) {
            abort(404, 'Aucune pièce jointe pour cette demande.');
        }

        $chemin = storage_path('app/public/' . $demande->cni_path);

        if (!file_exists($chemin)) {
            abort(404, 'Fichier introuvable.');
        }

        return response()->file($chemin);
    }
    
}