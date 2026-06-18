<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11pt;
            color: #000;
            padding: 20px;
        }

        /* ─── Layout principal ─── */
        .page {
            border: 2px solid #000;
            padding: 16px;
            min-height: 260mm;
        }

        /* ─── En-tête ─── */
        .entete {
            display: table;
            width: 100%;
            margin-bottom: 16px;
        }

        .entete-gauche {
            display: table-cell;
            width: 35%;
            vertical-align: top;
            font-size: 9pt;
            border-right: 1px solid #000;
            padding-right: 12px;
        }

        .entete-centre {
            display: table-cell;
            width: 30%;
            vertical-align: middle;
            text-align: center;
            padding: 0 12px;
        }

        .entete-droite {
            display: table-cell;
            width: 35%;
            vertical-align: top;
            text-align: center;
            font-size: 9pt;
            border-left: 1px solid #000;
            padding-left: 12px;
        }

        .entete-gauche p { margin-bottom: 3px; font-weight: bold; }

        .titre-republique {
            font-size: 10pt;
            font-weight: bold;
            text-align: center;
            margin-bottom: 4px;
        }

        .devise {
            font-size: 8pt;
            text-align: center;
            font-style: italic;
            margin-bottom: 8px;
        }

        .embleme {
            width: 60px;
            height: 60px;
            margin: 0 auto 6px auto;
            display: block;
        }

        .entete-droite .etat-civil {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 4px;
        }

        .entete-droite .centre {
            font-size: 9pt;
            font-style: italic;
        }

        /* ─── Titre principal ─── */
        .titre-principal {
            text-align: center;
            border-top: 2px solid #000;
            border-bottom: 2px solid #000;
            padding: 8px 0;
            margin-bottom: 16px;
        }

        .titre-principal h1 {
            font-size: 20pt;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .titre-principal p {
            font-size: 10pt;
            margin-top: 2px;
        }

        /* ─── Numéro registre ─── */
        .registre {
            font-size: 10pt;
            margin-bottom: 16px;
        }

        /* ─── Corps du document ─── */
        .corps {
            font-size: 11pt;
            line-height: 2;
            margin-bottom: 20px;
        }

        .corps .ligne {
            border-bottom: 1px dotted #555;
            display: inline-block;
            min-width: 200px;
            font-weight: bold;
        }

        /* ─── Section mentions ─── */
        .mentions {
            border: 1px solid #000;
            padding: 10px;
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .mentions h3 {
            text-align: center;
            font-size: 11pt;
            margin-bottom: 10px;
            text-decoration: underline;
        }

        .mentions .mention-ligne {
            font-size: 9pt;
            line-height: 2.2;
            border-bottom: 1px dotted #aaa;
        }

        /* ─── Signature ─── */
        .signature-bloc {
            display: table;
            width: 100%;
            margin-top: 20px;
        }

        .signature-gauche {
            display: table-cell;
            width: 50%;
            font-size: 10pt;
            vertical-align: top;
        }

        .signature-droite {
            display: table-cell;
            width: 50%;
            text-align: right;
            font-size: 10pt;
            vertical-align: top;
        }

        .signature-droite .lieu-date {
            margin-bottom: 40px;
        }

        .signature-droite .officier {
            font-style: italic;
            font-weight: bold;
        }

        /* ─── Référence ─── */
        .reference {
            text-align: center;
            font-size: 8pt;
            color: #555;
            margin-top: 16px;
            border-top: 1px solid #ccc;
            padding-top: 8px;
        }
    </style>
</head>
<body>
<div class="page">

    {{-- ── En-tête ── --}}
    <div class="entete">

        <div class="entete-gauche">
            <p>RÉPUBLIQUE DE CÔTE D'IVOIRE</p>
            <p>RÉGION DE {{ strtoupper($demande->region ?? 'N/A') }}</p>
            <p>DÉPARTEMENT DE {{ strtoupper($demande->departement ?? 'N/A') }}</p>
            <p>COMMUNE DE {{ strtoupper($demande->lieu_naissance) }}</p>
        </div>

        <div class="entete-centre">
            <p class="titre-republique">RÉPUBLIQUE DE CÔTE D'IVOIRE</p>
            <p class="devise">Union &mdash; Discipline &mdash; Travail</p>
            {{-- Logo --}}
            <img src="{{ public_path('img/embleme.png') }}" class="embleme" alt="Armoiries">
        </div>

        <div class="entete-droite">
            <p class="etat-civil">ÉTAT CIVIL</p>
            <p class="centre">CENTRE D'ÉTAT CIVIL</p>
            <p class="centre">DE {{ strtoupper($demande->lieu_naissance) }}</p>
        </div>

    </div>

    {{-- ── Titre principal ── --}}
    <div class="titre-principal">
        <h1>EXTRAIT</h1>
        <p>du Registre des actes de l'État Civil pour l'année
            {{ \Carbon\Carbon::parse($demande->date_naissance)->format('Y') }}
        </p>
    </div>

    {{-- ── Numéro de registre ── --}}
    <p class="registre">
        N° <strong>{{ str_pad($demande->id, 4, '0', STR_PAD_LEFT) }}</strong>
        DU <strong>{{ $demande->created_at->format('d/m/Y') }}</strong> du Registre
    </p>

    {{-- ── Corps ── --}}
    <div class="corps">
        <p>
            Le <span class="ligne">{{ \Carbon\Carbon::parse($demande->date_naissance)->translatedFormat('j F Y') }}</span>
        </p>
        <p>
            est né(e) &nbsp;<span class="ligne">{{ strtoupper($demande->nom) }} {{ $demande->prenom }}</span>
        </p>
        <p>
            à <span class="ligne">{{ strtoupper($demande->lieu_naissance) }}</span>
        </p>
        <p>
            Motif de la demande : <span class="ligne">{{ $demande->motif_demande }}</span>
        </p>
        <p>
            Téléphone : <span class="ligne">{{ $demande->numero_telephone }}</span>
        </p>
    </div>

    {{-- ── Mentions ── --}}
    <div class="mentions">
        <h3>MENTIONS (éventuellement)</h3>
        <p class="mention-ligne">Marié(e) le ___/___/______ &nbsp;&nbsp; à ________________________________</p>
        <p class="mention-ligne">Avec ___________________________________________________________________</p>
        <p class="mention-ligne">Mariage dissous par décision de divorce en date du _______________________</p>
        <p class="mention-ligne">Décédé(e) le ___/___/______ &nbsp;&nbsp; à ________________________________</p>
    </div>

    {{-- ── Certification ── --}}
    <p style="font-size:10pt;margin-bottom:20px;">
        Certifié le présent extrait conforme aux indications portées au registre.
    </p>

    {{-- ── Signature ── --}}
    <div class="signature-bloc">
        <div class="signature-gauche">
            <p style="font-size:9pt;color:#555;">Réf : DEM-{{ str_pad($demande->id, 6, '0', STR_PAD_LEFT) }}</p>
            <p style="font-size:9pt;color:#555;">Statut : {{ $demande->statut }}</p>
        </div>
        <div class="signature-droite">
            <p class="lieu-date">
                Délivré à <strong>{{ strtoupper($demande->lieu_naissance) }}</strong>
                le {{ now()->translatedFormat('j F Y') }}
            </p>
            <p class="officier">L'Officier d'État Civil</p>
            <p style="font-size:9pt;font-style:italic;margin-top:4px;">
                {{ auth()->user()->name ?? '' }}
            </p>
            <br><br>
            <p>_______________________________</p>
        </div>
    </div>

    {{-- ── Référence bas de page ── --}}
    <div class="reference">
        Portail National de l'État Civil — République de Côte d'Ivoire —
        Document généré le {{ now()->format('d/m/Y à H:i') }}
    </div>

</div>
</body>
</html>