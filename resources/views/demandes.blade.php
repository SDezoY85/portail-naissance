@extends('layouts.base')
@section('titre', 'Suivi des Demandes')

@section('contenu')

{{-- Fil d'Ariane --}}
<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <span class="current">Suivi des demandes</span>
</nav>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
        <h2 class="card-title" style="margin-bottom:0;">Suivi des demandes</h2>
        <a href="{{ url('/demande/nouvelle') }}" class="btn btn-green">＋ &nbsp;Nouvelle demande</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>N° Enregistrement</th>
                    <th>Nom &amp; Prénoms</th>
                    <th>Motif Demande</th>
                    <th>Statut Dossier</th>
                    <th>Date Création</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                
                @forelse($demandes as $demande)
                    <tr>
                        <td><strong>#00{{ $demande['id'] }}</strong></td>
                        <td>{{ $demande['nom'] }}&nbsp;{{ $demande['prenom'] }}</td>
                        <td>{{ $demande['motif_demande'] }}</td>
                        <td>
                            <span class="badge badge-{{ Str::slug($demande['statut']) }}">
                                {{ $demande['statut'] }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($demande['created_at'])->format('d/m/Y') }}</td>
                        <td>
                            <div class="action-btns">
                                <button class="btn-icon edit" title="Modifier">✏️</button>
                                <button class="btn-icon del" title="Supprimer"
                                    onclick="return confirm('Confirmer la suppression de la demande #00{{ $demande['id'] }} ?')">🗑️</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:var(--text-muted);padding:32px;">
                            Aucune demande enregistrée pour le moment.
                            <br><br>
                            <a href="{{ url('/demande/nouvelle') }}" class="btn btn-green">Déposer une demande</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer carte --}}
    <div class="card-footer">
        <img src="{{ asset('img/embleme.png') }}" alt="Armoiries Côte d'Ivoire">
    </div>

</div>

@endsection
