@extends('layouts.base')
@section('titre', 'Modifier demande #' . $demande->id)

@section('contenu')

<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <a href="{{ route('demandes.index') }}">Liste des demandes</a>
    <span class="sep">›</span>
    <a href="{{ route('demandes.show', $demande) }}">#00{{ $demande->id }}</a>
    <span class="sep">›</span>
    <span class="current">Modifier</span>
</nav>

<div class="card">
    <h2 class="card-title">Modifier le statut — {{ $demande->nom }} {{ $demande->prenom }}</h2>

    @if($errors->any())
        <div class="alert alert-error">
            @foreach($errors->all() as $e)
                <p>{{ $e }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('demandes.update', $demande) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row form-row-2">
            <div class="form-group">
                <label class="form-label" for="statut">Nouveau statut</label>
                <div class="select-wrap">
                    <select id="statut" name="statut" class="form-control">
                        <option value="{{ $demande->statut }}">
                            {{ $demande->statut }} (actuel)
                        </option>
                        @foreach($demande->transitionsAutorisees() as $s)
                            <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <img src="{{ asset('img/embleme.png') }}" alt="Armoiries">
            <div style="display:flex;gap:12px;">
                <button type="submit" class="btn btn-green">💾 Enregistrer</button>
                <a href="{{ route('demandes.show', $demande) }}" class="btn btn-outline">Annuler</a>
            </div>
        </div>

    </form>
</div>

@endsection