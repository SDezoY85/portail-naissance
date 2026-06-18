<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titre', 'Portail National') - Portail National État Civil CI</title>

    <style>
        /* ─── Reset & base ─────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 14px;
            background-color: #f5f0e8;
            color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ─── Variables couleurs ────────────────────────────── */
        :root {
            --navy:        #0d2249;
            --gold:        #c8902a;
            --green:       #2e7d32;
            --green-light: #4caf50;
            --red:         #c62828;
            --bg:          #f5f0e8;
            --white:       #ffffff;
            --border:      #d0c8b8;
            --text-muted:  #666;
            --orange:      #ff8200;
            --orange-light:#ffa040;
        }

        /* ─── Header ────────────────────────────────────────── */
        .header {
            background-color: var(--navy);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            border-top: 3px solid var(--gold);
            flex-shrink: 0;
            position: relative;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 6px;
            background: linear-gradient(to right, #ff8200 33%, #ffffff 33%, #ffffff 66%, #009e49 66%);
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .header-brand img {
            height: 46px;
            width: auto;
        }

        .header-brand span {
            color: var(--white);
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .notif-btn {
            position: relative;
            background: none;
            border: none;
            cursor: pointer;
            color: var(--white);
        }

        .notif-btn .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--gold);
            color: var(--white);
            font-size: 10px;
            font-weight: 700;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--white);
            cursor: pointer;
        }

        .user-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #3a5580;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 15px;
            color: var(--white);
        }

        .user-name { font-size: 14px; font-weight: 600; }
        .user-role { font-size: 11px; color: #a0b4cc; }

        /* ─── Navbar ─────────────────────────────────────────── */
        .navbar {
            background-color: var(--white);
            padding: 0 32px;
            display: flex;
            align-items: center;
            gap: 4px;
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            flex-shrink: 0;
        }

        .navbar a {
            text-decoration: none;
            color: #444;
            font-weight: 600;
            font-size: 14px;
            padding: 16px 18px;
            border-bottom: 3px solid transparent;
            transition: color .2s, border-color .2s;
            white-space: nowrap;
        }

        .navbar a:hover { color: var(--navy); }

        .navbar a.active {
            color: var(--gold);
            border-bottom-color: var(--gold);
        }

        /* ─── Header et Navbar fixes ────────────────────────────── */
        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }

        .navbar {
            position: fixed;
            top: 70px; /* hauteur du header */
            left: 0;
            right: 0;
            z-index: 999;
        }

        /* Compenser la hauteur du header + navbar pour le contenu */
        .main {
            margin-top: 120px; /* 70px header + 50px navbar */
        }

        /* ─── Main ──────────────────────────────────────────── */
        .main {
            flex: 1;
            padding: 28px 32px;
        }

        /* ─── Fil d'Ariane ──────────────────────────────────── */
        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .breadcrumb a { color: var(--text-muted); text-decoration: none; }
        .breadcrumb a:hover { text-decoration: underline; }
        .breadcrumb .sep { color: #bbb; }
        .breadcrumb .current { color: #333; font-weight: 500; }

        /* ─── Message flash ─────────────────────────────────── */
        .alert {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }

        .alert-success {
            background: #e8f5e9;
            color: #1b5e20;
            border: 1px solid #a5d6a7;
        }

        .alert-error {
            background: #ffebee;
            color: #b71c1c;
            border: 1px solid #ef9a9a;
        }

        /* ─── Carte ─────────────────────────────────────────── */
        .card {
            background: var(--white);
            border-radius: 10px;
            border: 1px solid var(--border);
            padding: 32px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        }

        .card-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 28px;
        }

        /* ─── Formulaire ────────────────────────────────────── */
        .form-row {
            display: grid;
            gap: 20px 24px;
            margin-bottom: 20px;
        }

        .form-row-2  { grid-template-columns: 1fr 1fr; }
        .form-row-2b { grid-template-columns: 1fr 1fr auto; align-items: end; }

        .form-row-3  { grid-template-columns: 1fr 1fr 1fr; }
        .form-row-3b { grid-template-columns: 1fr 1fr 1fr auto; align-items: end; }

        .form-row-4  { grid-template-columns: 1fr 1fr 1fr 1fr; }
        .form-row-4b { grid-template-columns: 1fr 1fr 1fr 1fr; align-items: end; }

        .form-group { display: flex; flex-direction: column; gap: 6px; }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #333;
        }

        .form-label .required { color: var(--red); margin-left: 2px; }

        .form-control {
            border: 1.5px solid var(--border);
            border-radius: 6px;
            padding: 9px 12px;
            font-size: 14px;
            color: #222;
            background: var(--white);
            transition: border-color .2s, box-shadow .2s;
            width: 100%;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--navy);
            box-shadow: 0 0 0 3px rgba(13,34,73,.12);
        }

        .form-control.is-invalid { border-color: var(--red); }

        .invalid-feedback {
            color: var(--red);
            font-size: 12px;
            margin-top: 2px;
        }

        .input-icon { position: relative; }
        .input-icon .form-control { padding-right: 36px; }

        select.form-control { appearance: none; cursor: pointer; padding-right: 36px; }

        .select-wrap { position: relative; }
        .select-wrap::after {
            content: '▾';
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
            font-size: 13px;
        }

        /* ─── Boutons ───────────────────────────────────────── */
        .btn {
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color .2s, transform .1s;
            text-align: center;
            display: inline-block;
            text-decoration: none;
        }

        .btn:active { transform: scale(.97); }

        .btn-orange {
            background-color: var(--orange);
            color: var(--white);
            padding: 10px 24px;
        }

        .btn-orange:hover { background-color: var(--orange-light); }

        .btn-green {
            background-color: var(--green);
            color: var(--white);
            padding: 10px 24px;
        }

        .btn-green:hover { background-color: var(--green-light); }

        .btn-green-tall {
            background-color: var(--green);
            color: var(--white);
            padding: 12px 22px;
            line-height: 1.3;
            white-space: nowrap;
        }

        .btn-green-tall:hover { background-color: var(--green-light); }

        .btn-outline {
            background: none;
            color: var(--navy);
            border: 1.5px solid var(--border);
            padding: 9px 22px;
        }

        .btn-outline:hover { background: #f0ebe0; }

        /* ─── Filtre ────────────────────────────────────────── */
        .filter-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        @media (max-width: 600px) {
            .form-row-2b { grid-template-columns: 1fr; }
            .filter-actions { flex-direction: row; }
        }

        /* ─── Table ─────────────────────────────────────────── */
        .section-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .table-wrap {
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 28px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr { background-color: #f0ebe0; }

        thead th {
            text-align: left;
            padding: 10px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #333;
            border-bottom: 1px solid var(--border);
        }

        tbody tr { border-bottom: 1px solid #ede8de; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #faf7f2; }

        tbody td {
            padding: 10px 14px;
            font-size: 13px;
            color: #333;
        }

        /* ─── Badges statut ─────────────────────────────────── */
        .badge {
            display: inline-block;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        /* utilisé via Str::slug() dans la vue */
        .badge-validee        { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7; }
        .badge-en-attente     { background: #fff3e0; color: #e65100; border: 1px solid #ffcc80; }
        .badge-en-cours       { background: #e3f2fd; color: #1565c0; border: 1px solid #90caf9; }
        .badge-rejetee        { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a; }

        /* ─── Actions icônes ────────────────────────────────── */
        .action-btns { display: flex; gap: 8px; align-items: center; }

        .btn-icon {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px 6px;
            border-radius: 4px;
            transition: background .15s;
            font-size: 15px;
        }

        .btn-icon.edit { color: var(--green); }
        .btn-icon.edit:hover { background: #e8f5e9; }
        .btn-icon.del  { color: var(--red); }
        .btn-icon.del:hover  { background: #ffebee; }

        /* ─── Footer carte ──────────────────────────────────── */
        .card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid var(--border);
        }

        .card-footer img { height: 60px; opacity: .85; }

        /* ─── Footer page ───────────────────────────────────── */
        .page-footer {
            background: var(--navy);
            color: #a0b4cc;
            text-align: center;
            font-size: 12px;
            padding: 14px;
            border-top: 3px solid var(--gold);
            flex-shrink: 0;
        }

        /* ─── Page accueil ──────────────────────────────────── */
        .home-hero {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 60px 20px;
            text-align: center;
        }

        .home-hero img {
            height: 110px;
            margin-bottom: 28px;
        }

        .home-hero h1 {
            font-size: 26px;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 12px;
        }

        .home-hero p {
            color: var(--text-muted);
            font-size: 15px;
            max-width: 520px;
            margin-bottom: 32px;
            line-height: 1.6;
        }

        .home-actions { display: flex; gap: 16px; flex-wrap: wrap; justify-content: center; }

        /* ─── Responsive ────────────────────────────────────── */
        @media (max-width: 900px) {
            .form-row-3, .form-row-3b { grid-template-columns: 1fr 1fr; }
        }

        @media (max-width: 600px) {
            .header  { padding: 0 16px; }
            .navbar  { padding: 0 12px; overflow-x: auto; }
            .main    { padding: 16px; }
            .card    { padding: 20px; }
            .form-row-3, .form-row-3b { grid-template-columns: 1fr; }
            .header-brand span { font-size: 14px; }
        }
    </style>
</head>
<body>

{{-- ══════════ HEADER ══════════ --}}
<header class="header">
    <div class="header-brand">
        <img src="{{ asset('img/embleme.png') }}" alt="Armoiries Côte d'Ivoire">
        <span>Portail National de l'État Civil - Côte d'Ivoire</span>
    </div>

    <div class="header-right">
        @auth
        {{-- <button class="notif-btn" title="Notifications" aria-label="Notifications">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
            </svg>
            <span class="notif-badge">1</span>
        </button> --}}

        <div class="user-info">
            <div class="user-avatar">
                {{ auth()->user()->estAgent() ? '🛡️' : '👤' }}
                {{-- {{ strtoupper(substr(auth()->user()->name, 0, 2)) }} --}}
            </div>
            <div>
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">
                    {{ auth()->user()->estAgent() ? 'Agent' : 'Citoyen' }}
                    {{-- {{ auth()->user()->estAgent() ? '🛡️ Agent' : '👤 Citoyen' }} --}}
                </div>
            </div>
            {{-- <svg width="14" height="14" fill="none" stroke="white" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="6 9 12 15 18 9"/>
            </svg> --}}
        </div>
        @endauth
    </div>
</header>

{{-- ══════════ NAVBAR ══════════ --}}
<nav class="navbar">
    <a href="{{ route('accueil') }}"
        class="{{ request()->routeIs('accueil') ? 'active' : '' }}">Accueil</a>

    @auth
        <a href="{{ route('demandes.create') }}"
            class="{{ request()->routeIs('demandes.create') ? 'active' : '' }}">Nouvelle demande</a>

        <a href="{{ route('demandes.index') }}"
            class="{{ request()->routeIs('demandes.index') ? 'active' : '' }}">
            {{ auth()->user()->estAgent() ? 'Toutes les demandes' : 'Mes demandes' }}
        </a>

        @if(auth()->user()->estAgent())
            <a href="{{ route('demandes.stats') }}"
                class="{{ request()->routeIs('demandes.stats') ? 'active' : '' }}">Statistiques
            </a>
        @endif

        @if(auth()->user()->estAgent())
            <a href="{{ route('agents.create') }}"
                class="{{ request()->routeIs('agents.create') ? 'active' : '' }}">
                Créer un agent
            </a>
        @endif

        @if(auth()->user()->estAgent())
            <a href="{{ route('users.index') }}"
                class="{{ request()->routeIs('users.index') ? 'active' : '' }}">
                Utilisateurs
            </a>
        @endif        

    @endauth

    {{-- Déconnexion / Connexion --}}
    <div style="margin-left:auto;display:flex;align-items:center;gap:12px;">
        @auth
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-outline" style="padding:6px 16px;">
                    Déconnexion
                </button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-orange" style="padding:6px 16px; color:white">Connexion</a>
            <a href="{{ route('register') }}" class="btn btn-green" style="padding:6px 16px;color:white">Inscription</a>
        @endauth
    </div>
</nav>
{{-- ══════════ CONTENU ══════════ --}}
<main class="main">

    {{-- Message flash succès --}}
    @if(session('succes'))
        <div class="alert alert-success">
            ✅ {{ session('succes') }}
        </div>
    @endif

    {{-- Message flash erreur --}}
    @if(session('error'))
        <div class="alert alert-error">
            ❌ {{ session('error') }}
        </div>
    @endif

    @yield('contenu')
</main>

{{-- ══════════ FOOTER ══════════ --}}
<footer class="page-footer">
    <small>© {{ date('Y') }} - Portail National État Civil - République de Côte d'Ivoire - Ministère de l'Intérieur et de la Sécurité</small>
</footer>

</body>
</html>
