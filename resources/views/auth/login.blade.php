@extends('layouts.base')
@section('titre', 'Connexion')

@section('contenu')

{{-- <nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <span class="current">Connexion</span>
</nav> --}}

<div style="max-width:480px;margin:0 auto;">
    <div class="card">
        <div style="text-align:center;margin-bottom:28px;">
            <img src="{{ asset('img/embleme.png') }}" alt="Armoiries" style="height:70px;margin-bottom:16px;">
            <h2 class="card-title" style="margin-bottom:4px;">Connexion</h2>
            <p style="color:var(--text-muted);font-size:13px;">Portail National de l'État Civil</p>
        </div>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $erreur)
                    <p>{{ $erreur }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label" for="email">
                    Adresse e-mail <span class="required">*</span>
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                    placeholder="Ex : konan@example.ci"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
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
                    placeholder="••••••••"
                    required
                >
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
                <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    Se souvenir de moi
                </label>

                @if(Route::has('password.request'))
                    <a href="{{ route('password.request') }}" style="font-size:13px;color:var(--navy);">
                        Mot de passe oublié ?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn btn-green" style="width:100%;padding:12px;">
                Se connecter
            </button>

        </form>

        <p style="text-align:center;margin-top:20px;font-size:13px;color:var(--text-muted);">
            Pas encore de compte ?
            <a href="{{ route('register') }}" style="color:var(--navy);font-weight:600;">S'inscrire</a>
        </p>

    </div>
</div>

@endsection