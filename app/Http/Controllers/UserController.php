<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Liste des utilisateurs
    public function index(Request $request)
    {
        if (!$request->user()->estAgent()) {
            abort(403, 'Accès réservé aux agents.');
        }

        $query = User::orderBy('role')->orderBy('name');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('email', 'LIKE', '%' . $request->search . '%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(10);

        return view('users.index', compact('users'));
    }

    // Changer le rôle
    public function changerRole(Request $request, User $user)
    {
        if (!$request->user()->estAgent()) {
            abort(403);
        }

        // Un agent ne peut pas changer son propre rôle
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas modifier votre propre rôle.');
        }

        $request->validate([
            'role' => 'required|in:citoyen,agent',
        ]);

        $user->update(['role' => $request->role]);

        return back()->with('succes', 'Rôle de ' . $user->name . ' mis à jour.');
    }

    // Activer / Désactiver un compte
    public function toggleActif(Request $request, User $user)
    {
        if (!$request->user()->estAgent()) {
            abort(403);
        }

        // Un agent ne peut pas se désactiver lui-même
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Vous ne pouvez pas désactiver votre propre compte.');
        }

        $user->update(['actif' => !$user->actif]);

        $msg = $user->actif ? 'Compte activé.' : 'Compte désactivé.';

        return back()->with('succes', $user->name . ' — ' . $msg);
    }
}