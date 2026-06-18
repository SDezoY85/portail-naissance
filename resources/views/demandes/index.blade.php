@extends('layouts.base')
@section('titre', 'Suivi des Demandes')

@section('contenu')

@if(session('succes'))
    <div style="border: 2px solid black; padding: 8px;">
        {{ session('succes') }}
    </div>
@endif

{{-- Fil d'Ariane --}}
<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <span class="current">Liste des demandes</span>
</nav>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
        <h2 class="card-title" style="margin-bottom:0;">Liste des demandes</h2>
        <span class="badge badge-en-attente">⏳ {{ $stats['en_attente'] }} En attente</span>
        <span class="badge badge-validee">✅ {{ $stats['validee'] }} Validée(s)</span>
        <span class="badge badge-en-cours">⚙️ {{ $stats['en_cours'] }} En cours</span>
        <span class="badge badge-rejetee">❌ {{ $stats['rejetee'] }} Rejetée(s)</span>
        <a href="{{ route('demandes.create') }}" class="btn btn-green">＋ &nbsp;Nouvelle demande</a>
    </div>
    @if(auth()->user()->estAgent())
        <form action="{{ route('demandes.index') }}" method="GET">
            
            <div class="form-row form-row-4b">

                {{-- Recherche par nom --}}
                <div class="form-group">
                    <label class="form-label" for="search">Rechercher par nom / prénom</label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Ex : DEZO..."
                    >
                </div>

                {{-- Filtre par statut --}}
                <div class="form-group">
                    <label class="form-label" for="statut">Filtrer par statut</label>
                    <div class="select-wrap">
                        <select id="statut" name="statut" class="form-control">
                            <option value="">Tous les statuts</option>
                            <option value="En attente" {{ request('statut') == 'En attente' ? 'selected' : '' }}>⏳ En attente</option>
                            <option value="En cours"   {{ request('statut') == 'En cours'   ? 'selected' : '' }}>⚙️ En cours</option>
                            <option value="Validée"    {{ request('statut') == 'Validée'    ? 'selected' : '' }}>✅ Validée</option>
                            <option value="Rejetée"    {{ request('statut') == 'Rejetée'    ? 'selected' : '' }}>❌ Rejetée</option>
                        </select>
                    </div>
                </div>

                {{-- Boutons d'action --}}
                <div class="form-group">
                    <button type="submit" class="btn btn-green">🔍 Rechercher / Filtrer</button>
                </div>

                <div class="form-group">
                    <a href="{{ route('demandes.index') }}" class="btn btn-outline">🔄 Effacer</a>
                </div>

            </div>
        </form>
    @endif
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
                {{-- Attention : Correction du colspan en cas de tableau vide (6 colonnes au total) --}}
                @forelse($demandes as $demande)
                    <tr>
                        <td><strong>#00{{ $demande->id }}</strong></td>
                        <td>{{ $demande->nom }}&nbsp;{{ $demande->prenom }}</td>
                        <td>{{ $demande->motif_demande }}</td>
                        <td>
                            <span class="badge badge-{{ Str::slug($demande->statut) }}">
                                {{ $demande->statut }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($demande->created_at)->format('d/m/Y') }}</td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('demandes.show', $demande) }}" class="btn-icon edit" title="Voir">👁️</a>
                                <a href="{{ route('demandes.edit', $demande) }}" class="btn-icon edit" title="Modifier">✏️</a>
                                <form action="{{ route('demandes.destroy', $demande) }}" method="POST" style="display:inline"
                                onsubmit="return confirm('Confirmer la suppression de la demande #00{{ $demande->id }} ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-icon del" title="Supprimer">🗑️</button>
                            </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;color:#64748b;padding:32px;">
                            Aucune demande ne correspond à vos critères de recherche.
                            <br><br>
                            <a href="{{ route('demandes.index') }}" class="btn btn-secondary">Voir toutes les demandes</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($demandes->hasPages())
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;flex-wrap:wrap;gap:8px;">
            <p style="font-size:13px;color:var(--text-muted);">
                Affichage de {{ $demandes->firstItem() }} à {{ $demandes->lastItem() }}
                sur {{ $demandes->total() }} demande(s)
            </p>
            <div style="display:flex;gap:6px;align-items:center;">
                {{-- Précédent --}}
                @if($demandes->onFirstPage())
                    <span class="btn btn-outline" style="padding:6px 14px;opacity:.4;cursor:not-allowed;">← Précédent</span>
                @else
                    <a href="{{ $demandes->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                        class="btn btn-outline" style="padding:6px 14px;">← Précédent</a>
                @endif

                {{-- Numéros de pages --}}
                @foreach($demandes->getUrlRange(1, $demandes->lastPage()) as $page => $url)
                    @if($page == $demandes->currentPage())
                        <span class="btn btn-green" style="padding:6px 12px;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}"
                            class="btn btn-outline" style="padding:6px 12px;">{{ $page }}</a>
                    @endif
                @endforeach

                {{-- Suivant --}}
                @if($demandes->hasMorePages())
                    <a href="{{ $demandes->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                        class="btn btn-green" style="padding:6px 14px;">Suivant →</a>
                @else
                    <span class="btn btn-outline" style="padding:6px 14px;opacity:.4;cursor:not-allowed;">Suivant →</span>
                @endif
            </div>
        </div>
    @endif

    {{-- Footer carte --}}
    <div class="card-footer">
        <img src="{{ asset('img/embleme.png') }}" alt="Armoiries Côte d'Ivoire">
    </div>

</div>
@endsection