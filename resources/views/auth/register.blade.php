@extends('layouts.base')
@section('titre', 'Inscription')

@section('contenu')

<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <span class="current">Inscription</span>
</nav>

<div style="max-width:480px;margin:0 auto;">
    <div class="card">
        <div style="text-align:center;margin-bottom:28px;">
            <img src="{{ asset('img/embleme.png') }}" alt="Armoiries" style="height:70px;margin-bottom:16px;">
            <h2 class="card-title" style="margin-bottom:4px;">Créer un compte</h2>
            <p style="color:var(--text-muted);font-size:13px;">Portail National de l'État Civil</p>
        </div>

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $erreur)
                    <p>{{ $erreur }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label" for="name">
                    Nom complet <span class="required">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                    placeholder="Ex : KOUASSI Aya"
                    value="{{ old('name') }}"
                    required
                    autofocus
                >
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label" for="email">
                    Adresse e-mail <span class="required">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="Ex : kouassi@example.ci"
                    value="{{ old('email') }}"
                    required
                >
                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label" for="password">
                    Mot de passe <span class="required">*</span>
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                    placeholder="Minimum 8 caractères"
                    required
                >
                @error('password')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group" style="margin-bottom:24px;">
                <label class="form-label" for="password_confirmation">
                    Confirmer le mot de passe <span class="required">*</span>
                </label>
                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Répétez le mot de passe"
                    required
                >
            </div>

            <button type="submit" class="btn btn-green" style="width:100%;padding:12px;">
                Créer mon compte
            </button>

        </form>

        <p style="text-align:center;margin-top:20px;font-size:13px;color:var(--text-muted);">
            Déjà un compte ?
            <a href="{{ route('login') }}" style="color:var(--navy);font-weight:600;">Se connecter</a>
        </p>

    </div>
</div>

@endsection