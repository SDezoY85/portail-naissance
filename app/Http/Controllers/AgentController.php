<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    // Formulaire de création d'un agent
    public function create()
    {
        return view('agents.create');
    }

    // Enregistrer le nouvel agent
    public function store(Request $request)
    {
        // Vérifier que l'utilisateur connecté est bien un agent
        if (!$request->user()->estAgent()) {
            abort(403, 'Accès réservé aux agents.');
        }

        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique'       => 'Cette adresse e-mail est déjà utilisée.',
            'password.min'       => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'agent',
        ]);

        return redirect()->route('agents.create')
            ->with('succes', 'Compte agent créé avec succès.');
    }
}