@extends('layouts.base')
@section('titre', 'Statistiques des demandes')

@section('contenu')

<nav class="breadcrumb">
    <a href="{{ url('/') }}">Accueil</a>
    <span class="sep">›</span>
    <a href="{{ route('demandes.index') }}">Liste des demandes</a>
    <span class="sep">›</span>
    <span class="current">Statistiques</span>
</nav>

<div class="card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;">
        <h2 class="card-title" style="margin-bottom:0;">Statistiques des demandes</h2>
        <a href="{{ route('demandes.index') }}" class="btn btn-outline">← Retour à la liste</a>
    </div>

    {{-- Cartes résumé --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:16px;margin-bottom:32px;">
        <div style="background:#f0ebe0;border-radius:10px;padding:20px;text-align:center;border:1px solid var(--border);">
            <div style="font-size:32px;font-weight:700;color:var(--navy);">{{ $stats['total'] }}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Total</div>
        </div>
        <div style="background:#fff3e0;border-radius:10px;padding:20px;text-align:center;border:1px solid #ffcc80;">
            <div style="font-size:32px;font-weight:700;color:#e65100;">{{ $stats['en_attente'] }}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">En attente</div>
        </div>
        <div style="background:#e3f2fd;border-radius:10px;padding:20px;text-align:center;border:1px solid #90caf9;">
            <div style="font-size:32px;font-weight:700;color:#1565c0;">{{ $stats['en_cours'] }}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">En cours</div>
        </div>
        <div style="background:#e8f5e9;border-radius:10px;padding:20px;text-align:center;border:1px solid #a5d6a7;">
            <div style="font-size:32px;font-weight:700;color:#2e7d32;">{{ $stats['validee'] }}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Validées</div>
        </div>
        <div style="background:#ffebee;border-radius:10px;padding:20px;text-align:center;border:1px solid #ef9a9a;">
            <div style="font-size:32px;font-weight:700;color:#c62828;">{{ $stats['rejetee'] }}</div>
            <div style="font-size:13px;color:var(--text-muted);margin-top:4px;">Rejetées</div>
        </div>
    </div>

    {{-- Diagramme + Tableau côte à côte --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;align-items:center;">

        {{-- Diagramme secteur --}}
        <div style="display:flex;flex-direction:column;align-items:center;">
            <h3 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:16px;">
                Répartition par statut
            </h3>
            @if($stats['total'] > 0)
                <canvas id="chartStatuts" style="max-width:280px;max-height:280px;"></canvas>
            @else
                <p style="color:var(--text-muted);text-align:center;padding:40px;">
                    Aucune donnée à afficher.
                </p>
            @endif
        </div>

        {{-- Tableau détaillé --}}
        <div>
            <h3 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:16px;">
                Détail par statut
            </h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Statut</th>
                            <th>Nombre</th>
                            <th>Pourcentage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach([
                            ['label' => 'En attente', 'key' => 'en_attente', 'slug' => 'en-attente'],
                            ['label' => 'En cours',   'key' => 'en_cours',   'slug' => 'en-cours'],
                            ['label' => 'Validée',    'key' => 'validee',    'slug' => 'validee'],
                            ['label' => 'Rejetée',    'key' => 'rejetee',    'slug' => 'rejetee'],
                        ] as $ligne)
                        <tr>
                            <td><span class="badge badge-{{ $ligne['slug'] }}">{{ $ligne['label'] }}</span></td>
                            <td><strong>{{ $stats[$ligne['key']] }}</strong></td>
                            <td>
                                @if($stats['total'] > 0)
                                    {{ round(($stats[$ligne['key']] / $stats['total']) * 100, 1) }} %
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="card-footer">
        <img src="{{ asset('img/embleme.png') }}" alt="Armoiries">
    </div>
</div>

{{-- Chart.js --}}
@if($stats['total'] > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartStatuts').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['En attente', 'En cours', 'Validée', 'Rejetée'],
            datasets: [{
                data: [
                    {{ $stats['en_attente'] }},
                    {{ $stats['en_cours'] }},
                    {{ $stats['validee'] }},
                    {{ $stats['rejetee'] }}
                ],
                backgroundColor: ['#ff8200', '#1565c0', '#2e7d32', '#c62828'],
                borderColor: ['#ffffff'],
                borderWidth: 3,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 16,
                        font: { size: 13 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = ((context.parsed / total) * 100).toFixed(1);
                            return ` ${context.label} : ${context.parsed} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });
</script>
@endif

@endsection