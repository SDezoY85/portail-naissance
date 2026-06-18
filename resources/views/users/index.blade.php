@extends('layouts.base')
@section('titre', 'Gestion des utilisateurs')

@section('contenu')

<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <span class="current">Utilisateurs</span>
</nav>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;">
        <h2 class="card-title" style="margin-bottom:0;">Gestion des utilisateurs</h2>
        <a href="{{ route('agents.create') }}" class="btn btn-green">🛡️ &nbsp;Nouvel agent</a>
    </div>

    {{-- Filtres --}}
    <form action="{{ route('users.index') }}" method="GET">
        <div class="form-row form-row-3b" style="margin-bottom:24px;">

            <div class="form-group">
                <label class="form-label" for="search">Rechercher</label>
                <input type="text" id="search" name="search"
                    class="form-control"
                    value="{{ request('search') }}"
                    placeholder="Nom ou email...">
            </div>

            <div class="form-group">
                <label class="form-label" for="role">Filtrer par rôle</label>
                <div class="select-wrap">
                    <select id="role" name="role" class="form-control">
                        <option value="">Tous les rôles</option>
                        <option value="agent"   {{ request('role') == 'agent'   ? 'selected' : '' }}>🛡️ Agent</option>
                        <option value="citoyen" {{ request('role') == 'citoyen' ? 'selected' : '' }}>👤 Citoyen</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <button type="submit" class="btn btn-green">🔍 Filtrer</button>
            </div>

            <div class="form-group">
                <a href="{{ route('users.index') }}" class="btn btn-outline">🔄 Effacer</a>
            </div>

        </div>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut compte</th>
                    <th>Changer rôle</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr style="{{ !$user->actif ? 'opacity:.5;' : '' }}">
                        <td><strong>#{{ $user->id }}</strong></td>
                        <td>
                            {{ $user->name }}
                            @if($user->id === auth()->id())
                                <span class="badge badge-en-cours" style="font-size:10px;">Vous</span>
                            @endif
                        </td>
                        <td style="color:var(--text-muted);">{{ $user->email }}</td>
                        <td>
                            @if($user->estAgent())
                                <span class="badge badge-validee">🛡️ Agent</span>
                            @else
                                <span class="badge badge-en-attente">👤 Citoyen</span>
                            @endif
                        </td>
                        <td>
                            @if($user->estActif())
                                <span class="badge badge-validee">✅ Actif</span>
                            @else
                                <span class="badge badge-rejetee">🚫 Désactivé</span>
                            @endif
                        </td>

                        {{-- Changer rôle --}}
                        <td>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.role', $user) }}" method="POST" style="display:flex;gap:6px;align-items:center;">
                                    @csrf
                                    @method('PATCH')
                                    <div class="select-wrap" style="min-width:110px;">
                                        <select name="role" class="form-control" style="padding:5px 8px;font-size:12px;">
                                            <option value="citoyen" {{ $user->role == 'citoyen' ? 'selected' : '' }}>👤 Citoyen</option>
                                            <option value="agent"   {{ $user->role == 'agent'   ? 'selected' : '' }}>🛡️ Agent</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn-icon edit" title="Enregistrer">💾</button>
                                </form>
                            @else
                                <span style="color:var(--text-muted);font-size:12px;">—</span>
                            @endif
                        </td>

                        {{-- Activer / Désactiver --}}
                        <td>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.actif', $user) }}" method="POST" style="display:inline"
                                    onsubmit="return confirm('{{ $user->estActif() ? 'Désactiver' : 'Activer' }} le compte de {{ $user->name }} ?')">
                                    @csrf
                                    @method('PATCH')
                                    @if($user->estActif())
                                        <button type="submit" class="btn-icon del" title="Désactiver">🚫</button>
                                    @else
                                        <button type="submit" class="btn-icon edit" title="Activer">✅</button>
                                    @endif
                                </form>
                            @else
                                <span style="color:var(--text-muted);font-size:12px;">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;color:var(--text-muted);padding:32px;">
                            Aucun utilisateur trouvé.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div style="display:flex;align-items:center;justify-content:space-between;margin-top:16px;flex-wrap:wrap;gap:8px;">
            <p style="font-size:13px;color:var(--text-muted);">
                Affichage de {{ $users->firstItem() }} à {{ $users->lastItem() }}
                sur {{ $users->total() }} utilisateur(s)
            </p>
            <div style="display:flex;gap:6px;align-items:center;">
                @if($users->onFirstPage())
                    <span class="btn btn-outline" style="padding:6px 14px;opacity:.4;cursor:not-allowed;">← Précédent</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                        class="btn btn-outline" style="padding:6px 14px;">← Précédent</a>
                @endif

                @foreach($users->getUrlRange(1, $users->lastPage()) as $page => $url)
                    @if($page == $users->currentPage())
                        <span class="btn btn-green" style="padding:6px 12px;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}&{{ http_build_query(request()->except('page')) }}"
                            class="btn btn-outline" style="padding:6px 12px;">{{ $page }}</a>
                    @endif
                @endforeach

                @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}&{{ http_build_query(request()->except('page')) }}"
                        class="btn btn-green" style="padding:6px 14px;">Suivant →</a>
                @else
                    <span class="btn btn-outline" style="padding:6px 14px;opacity:.4;cursor:not-allowed;">Suivant →</span>
                @endif
            </div>
        </div>
    @endif

    <div class="card-footer">
        <img src="{{ asset('img/embleme.png') }}" alt="Armoiries">
    </div>

</div>

@endsection