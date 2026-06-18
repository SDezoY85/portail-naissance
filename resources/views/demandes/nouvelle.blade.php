@extends('layouts.base')
@section('titre', 'Nouvelle Demande')

@section('contenu')

{{-- Fil d'Ariane --}}
<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <span class="current">Nouvelle demande</span>
</nav>

<div class="card">
    <h2 class="card-title">Nouvelle Demande</h2>

    {{-- Erreurs de validation --}}
    @if($errors->any())
        <div class="alert alert-error">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul style="margin-top:6px;padding-left:18px;">
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('demandes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- ── Ligne 1 : Nom | Prénom  ── --}}
        <div class="form-row form-row-2">

            <div class="form-group">
                <label class="form-label" for="nom">
                    Nom : <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    class="form-control {{ $errors->has('nom') ? 'is-invalid' : '' }}"
                    placeholder="Ex : SEMEUN"
                    value="{{ old('nom') }}"
                    required
                >
                @error('nom')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="prenom">
                    Prénom(s) : <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    class="form-control {{ $errors->has('prenom') ? 'is-invalid' : '' }}"
                    placeholder="Ex : Yannick Dézo"
                    value="{{ old('prenom') }}"
                    required
                >
                @error('prenom')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>

        {{-- ── Ligne 2 : Date naissance | Lieu de naissance ── --}}
        <div class="form-row form-row-2">

            <div class="form-group">
                <label class="form-label" for="date_naissance">
                    Date de naissance <span class="required">*</span>
                </label>
                <input
                    type="date"
                    id="date_naissance"
                    name="date_naissance"
                    class="form-control {{ $errors->has('date_naissance') ? 'is-invalid' : '' }}"
                    value="{{ old('date_naissance') }}"
                    required
                >
                @error('date_naissance')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="lieu_naissance">
                    Lieu de naissance <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="lieu_naissance"
                    name="lieu_naissance"
                    class="form-control {{ $errors->has('lieu_naissance') ? 'is-invalid' : '' }}"
                    placeholder="Ex : Yamoussoukro"
                    value="{{ old('lieu_naissance') }}"
                    required
                >
                @error('lieu_naissance')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>

        {{-- ── Ligne 3 : Numéro Téléphone | Motif de la demande  ── --}}
        <div class="form-row form-row-2">

            <div class="form-group">
                <label class="form-label" for="numero_telephone">
                    Numéro de téléphone <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="numero_telephone"
                    name="numero_telephone"
                    class="form-control {{ $errors->has('numero_telephone') ? 'is-invalid' : '' }}"
                    placeholder="Ex : 0123456789"
                    value="{{ old('numero_telephone') }}"
                    required
                >
                @error('numero_telephone')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="motif_demande">
                    Motif de demande <span class="required">*</span>
                </label>
                <div class="select-wrap">
                    <select id="motif_demande" name="motif_demande"
                        class="form-control {{ $errors->has('motif_demande') ? 'is-invalid' : '' }}"
                        required>
                        <option value="">— Sélectionner —</option>
                        <option value="etudes"       {{ old('motif_demande') == 'etudes'       ? 'selected' : '' }}>Études / Scolarité</option>
                        <option value="mariage"      {{ old('motif_demande') == 'mariage' ? 'selected' : '' }}>Mariage</option>
                        <option value="passport"     {{ old('motif_demande') == 'passport'     ? 'selected' : '' }}>Passeport / Pièce d'identité</option>
                    </select>
                </div>
                @error('motif_demande')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>

        {{-- ── Ligne 4 : CNI ── --}}
        <div class="form-row form-row-2">
            <div class="form-group">
                <label class="form-label" for="cni">
                    Copie de votre CNI <span class="required">*</span>
                    <small style="color:var(--text-muted);font-weight:400;">(JPG, PNG ou PDF — max 2 Mo)</small>
                </label>
                <input
                    type="file"
                    id="cni"
                    name="cni"
                    class="form-control {{ $errors->has('cni') ? 'is-invalid' : '' }}"
                    accept=".jpg,.jpeg,.png,.pdf"
                >
                @error('cni')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row form-row-2">
            <button type="submit" class="btn btn-green-tall"> Enregistrer la demande </button>
            <input type="reset" class="btn btn-outline" value=" Réinitialiser ">
            {{-- <a href="{{ url('/') }}" class="btn btn-outline">Annuler</a> --}}
        </div>

    </form>

    {{-- Footer carte --}}
    <div class="card-footer">
        <img src="{{ asset('img/embleme.png') }}" alt="Armoiries Côte d'Ivoire">
    </div>

</div>

@endsection
