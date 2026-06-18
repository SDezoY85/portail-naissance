@extends('layouts.base')
@section('titre', 'Accueil')

@section('contenu')

<div class="home-hero">

    <img src="{{ asset('img/embleme.png') }}" alt="Armoiries Côte d'Ivoire">

    <h1>Bienvenue sur le Portail National de l'État Civil</h1>

    <p>
        Ce portail vous permet de soumettre et suivre vos demandes d'extraits d'actes
        de naissance, de mariage ou de décès auprès des services de l'État Civil
        de la République de Côte d'Ivoire.
    </p>

    <div class="home-actions">
        <a href="{{ route('demandes.create') }}" class="btn btn-green">
            ＋ &nbsp;Déposer une demande
        </a>
        <a href="{{ route('demandes.index') }}" class="btn btn-outline">
            📋 &nbsp;Suivre mes demandes
        </a>
    </div>


</div>

@endsection
