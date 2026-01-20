<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport institutionnel</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 12px; }
        h1 { font-size: 18px; margin-bottom: 6px; }
        h2 { font-size: 14px; margin: 16px 0 6px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #e2e8f0; padding: 6px; text-align: left; }
        th { background: #f8fafc; }
        .meta { margin-bottom: 10px; color: #64748b; }
        .kpi { display: inline-block; margin-right: 12px; }
    </style>
</head>
<body>
    <h1>Rapport institutionnel</h1>
    <div class="meta">
        Periode: {{ $periodeType }} {{ $periodeRef }}
    </div>

    <div>
        <div class="kpi">Budget total: {{ number_format($budgetsTotal, 2, '.', ' ') }}</div>
        <div class="kpi">Decaissements: {{ number_format($decaissements, 2, '.', ' ') }}</div>
        <div class="kpi">Taux execution: {{ $tauxExecution !== null ? $tauxExecution . ' %' : 'ND' }}</div>
        <div class="kpi">Risques critiques: {{ $risquesCritiques }}</div>
    </div>

    <h2>Indicateurs</h2>
    <table>
        <thead>
            <tr>
                <th>Element</th>
                <th>Indicateur</th>
                <th>Baseline</th>
                <th>Cible</th>
                <th>Derniere realisation</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($indicateurs as $indicateur)
                @php
                    $baseline = $indicateur->valeurs->firstWhere('type_valeur', 'BASELINE_N_1');
                    $cible = $indicateur->valeurs->firstWhere('type_valeur', 'CIBLE_N');
                    $realisation = $indicateur->valeurs->where('type_valeur', 'REALISATION')->sortByDesc('periode_ref')->first();
                @endphp
                <tr>
                    <td>{{ $indicateur->papElement?->code }}</td>
                    <td>{{ $indicateur->libelle }}</td>
                    <td>{{ $baseline?->valeur }}</td>
                    <td>{{ $cible?->valeur }}</td>
                    <td>{{ $realisation?->valeur }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun indicateur.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
