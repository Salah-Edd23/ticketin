@extends('clients.layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-center">🎟️ Mes Réservations</h2>

    @if($reservations->isEmpty())
        <div class="alert alert-info text-center">
            Vous n'avez encore réservé aucun billet.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle shadow-sm">
                <thead class="table-light text-center">
                    <tr>
                        <th>Événement</th>
                        <th>Date</th>
                        <th>Lieu</th>
                        <th>Billets</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $reservation)
                        <tr class="text-center">
                            <td>{{ $reservation->evenement->titre }}</td>
                            <td>{{ \Carbon\Carbon::parse($reservation->evenement->date)->format('d/m/Y') }}</td>
                            <td>{{ $reservation->evenement->lieu }}</td>
                            <td>{{ $reservation->quantite }}</td>
                            <td>
                                @if($reservation->status == 'confirmé')
                                    <span class="badge bg-success">Confirmée</span>
                                @else
                                    <span class="badge bg-secondary">En attente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('reservations.show', $reservation->id) }}" class="btn btn-outline-primary btn-sm">
                                    Voir
                                </a>
                                <a href="{{ route('reservations.pdf', $reservation->id) }}" class="btn btn-outline-success btn-sm ms-2">
                                    PDF
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
