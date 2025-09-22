<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Billets de l'événement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <h1>Billets de l'événement : {{ $event->titre }}</h1>

    <a href="{{ route('events.show', $event) }}" class="btn btn-secondary mb-3">Retour à l'événement</a>

    @if($billets->count())
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Type de billet</th>
                <th>Prix</th>
                <th>Places disponibles</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($billets as $billet)
            <tr>
                <td>{{ ucfirst($billet->type_billet) }}</td>
                <td>{{ number_format($billet->prix, 2, ',', ' ') }} MAD</td>
                <td>{{ $billet->places_disponibles }}</td>
                <td>{{ ucfirst($billet->statut) }}</td>
                <td>
                    <a href="{{ route('billets.edit', [$event->id, $billet->id]) }}" class="btn btn-warning btn-sm">Modifier</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p>Aucun billet pour cet événement.</p>
    @endif
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
