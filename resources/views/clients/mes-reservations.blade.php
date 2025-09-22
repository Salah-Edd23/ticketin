@extends('clients.layout')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold text-center text-primary">🎟️ Mes Réservations</h2>

    @if($reservations->isEmpty())
        <div class="alert alert-info text-center">
            Vous n'avez effectué aucune réservation pour le moment.
        </div>
    @else
        <div class="row g-4">
            @foreach($reservations as $reservation)
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-4 h-100">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3 text-dark">{{ $reservation->event->titre }}</h5>
                            <ul class="list-unstyled mb-3">
                                <li><i class="bi bi-calendar-event me-2"></i><strong>Date :</strong> {{ \Carbon\Carbon::parse($reservation->event->date)->format('d/m/Y') }}</li>
                                <li><i class="bi bi-geo-alt me-2"></i><strong>Lieu :</strong> {{ $reservation->event->lieu }}</li>
                                <li><i class="bi bi-ticket-perforated me-2"></i><strong>Billets :</strong> {{ $reservation->nombre_de_billets }}</li>
                                <li><i class="bi bi-currency-euro me-2"></i><strong>Total :</strong> {{ number_format($reservation->prix_total, 2) }} MAD</li>
                                <li><i class="bi bi-info-circle me-2"></i><strong>Statut :</strong> 
                                    <span class="badge bg-success">{{ ucfirst($reservation->status) }}</span>
                                </li>
                            </ul>

                           <a href="{{ route('reservations.ticket.pdf', $reservation->id) }}" 
   class="btn btn-outline-primary w-100 fw-bold" target="_blank">
   📥 Télécharger le ticket PDF
</a>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
