<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>PAP Export</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111827; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #e5e7eb; padding: 6px; text-align: left; }
        th { background: #f3f4f6; }
        .title { font-size: 16px; font-weight: bold; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="title">Export PAP</div>
    <table>
        <thead>
        <tr>
            <th>Code</th>
            <th>Niveau</th>
            <th>Libelle</th>
            <th>Parent</th>
            <th>Structure</th>
            <th>Annee</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($elements as $element)
            <tr>
                <td>{{ $element->code }}</td>
                <td>{{ $element->niveau }}</td>
                <td>{{ $element->libelle }}</td>
                <td>{{ $element->parent?->code }}</td>
                <td>{{ $element->responsableStructure?->nom }}</td>
                <td>{{ $element->anneePap?->annee }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>
