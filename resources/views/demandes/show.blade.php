@extends('layouts.base')
@section('titre', 'Demande #' . $demande->id)

@section('contenu')

<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <a href="{{ route('demandes.index') }}">Liste des demandes</a>
    <span class="sep">›</span>
    <span class="current">Demande #{{ $demande->id }}</span>
</nav>

@if(session('succes'))
    <div class="alert alert-success">✅ {{ session('succes') }}</div>
@endif

<div class="card">
    <h2 class="card-title">Détail de la demande #00{{ $demande->id }}</h2>

    <table>
        <tbody>
            <tr><td><strong>Nom</strong></td><td>{{ $demande->nom }}</td></tr>
            <tr><td><strong>Prénom(s)</strong></td><td>{{ $demande->prenom }}</td></tr>
            <tr><td><strong>Lieu de naissance</strong></td><td>{{ $demande->lieu_naissance }}</td></tr>
            <tr><td><strong>Date de naissance</strong></td><td>{{ \Carbon\Carbon::parse($demande->date_naissance)->format('d/m/Y') }}</td></tr>
            <tr><td><strong>Téléphone</strong></td><td>{{ $demande->numero_telephone }}</td></tr>
            <tr><td><strong>Motif</strong></td><td>{{ $demande->motif_demande }}</td></tr>
            <tr><td><strong>Statut</strong></td>
                <td>
                    <span class="badge badge-{{ Str::slug($demande->statut) }}">
                        {{ $demande->statut }}
                    </span>
                </td>
            </tr>
            <tr>
                <td><strong>Pièce d'identité</strong></td>
                <td>
                    @if($demande->cni_path)
                        <a href="{{ asset('storage/' . $demande->cni_path) }}" target="_blank" class="btn btn-outline" style="padding:4px 14px;">
                            📎 Ouvrir la pièce
                        </a>
                    @else
                        <span style="color:var(--text-muted);">Non fournie</span>
                    @endif
                </td>
            </tr>
            <tr><td><strong>Soumise le</strong></td><td>{{ $demande->created_at->format('d/m/Y à H:i') }}</td></tr>
        </tbody>
    </table>

    <div class="card-footer">
        <img src="{{ asset('img/embleme.png') }}" alt="Armoiries">
        <div style="display:flex;gap:12px;">
            <a href="{{ route('demandes.edit', $demande) }}" class="btn btn-green">✏️ Modifier le statut</a>
            
            @if($demande->statut === 'Validée')
                <a href="{{ route('demandes.recepisse', $demande) }}" class="btn btn-green">
                    📄 Télécharger le récépissé PDF
                </a>
            @endif
<a href="{{ route('demandes.cni', $demande) }}" target="_blank" class="btn btn-outline" style="padding:4px 14px;">
    📎 Ouvrir la pièce
</a>

            <form action="{{ route('demandes.destroy', $demande) }}" method="POST"
                onsubmit="return confirm('Confirmer la suppression ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline" style="color:var(--red);border-color:var(--red);">
                    🗑️ Supprimer
                </button>
            </form>

            <a href="{{ route('demandes.index') }}" class="btn btn-outline">← Retour</a>
        </div>
    </div>
</div>

@endsection