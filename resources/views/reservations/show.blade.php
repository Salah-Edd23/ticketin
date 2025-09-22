@extends('layouts.dashboard')
@section('title', 'Détail de la réservation')

@section('content')
<div class="card shadow-lg border-0 rounded-4 mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white rounded-top-4 d-flex align-items-center gap-3" style="min-height: 75px;">
        <i class="bi bi-clipboard-check fs-3"></i>
        <div>
            <h4 class="mb-0">Réservation #{{ $reservation->id }}</h4>
            <small class="text-white-50">Détails complets</small>
        </div>
    </div>
    <div class="card-body px-4 py-4">
        <div class="row g-3 mb-2">
            <div class="col-12 col-md-6">
                <div class="mb-3">
                    <span class="fw-semibold"><i class="bi bi-person-circle me-2 text-primary"></i>Client :</span>
                    <span class="ms-1">{{ $reservation->nom_client }}</span>
                </div>
                <div class="mb-3">
                    <span class="fw-semibold"><i class="bi bi-envelope-at me-2 text-primary"></i>Email :</span>
                    <span class="ms-1">{{ $reservation->email_client }}</span>
                </div>
                <div class="mb-3">
                    <span class="fw-semibold"><i class="bi bi-calendar-event me-2 text-primary"></i>Événement :</span>
                    <span class="ms-1">{{ $reservation->event->titre ?? '-' }}</span>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div class="mb-3">
                    <span class="fw-semibold"><i class="bi bi-ticket-detailed me-2 text-primary"></i>Nombre de billets :</span>
                    <span class="ms-1">{{ $reservation->nombre_de_billets }}</span>
                </div>
                <div class="mb-3">
                    <span class="fw-semibold"><i class="bi bi-award me-2 text-primary"></i>Type de billet :</span>
                    <span class="ms-1">{{ $reservation->type_billet }}</span>
                </div>
                <div class="mb-3">
                    <span class="fw-semibold"><i class="bi bi-cash-coin me-2 text-primary"></i>Prix total :</span>
                    <span class="ms-1">{{ number_format($reservation->prix_total, 2, ',', ' ') }} MAD</span>
                </div>
                <div>
                    <span class="fw-semibold"><i class="bi bi-info-circle me-2 text-primary"></i>Statut :</span>
                    @if($reservation->status === 'confirmée')
                        <span class="badge bg-success ms-1">Confirmée</span>
                    @else
                        <span class="badge bg-warning text-dark ms-1">{{ $reservation->status ?? 'En attente' }}</span>
                    @endif
                </div>
            </div>
        </div>
        <hr>
        <div class="d-flex flex-wrap gap-2 justify-content-end">
            <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-warning rounded-pill">
                <i class="bi bi-pencil"></i> Modifier
            </a>
            <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger rounded-pill">
                    <i class="bi bi-trash"></i> Supprimer
                </button>
            </form>
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary rounded-pill">
                <i class="bi bi-arrow-left-circle"></i> Retour à la liste
            </a>
        </div>
    </div>
</div>

<style>
    .card-header.bg-primary {
        background: linear-gradient(90deg, #0d6efd 80%, #0a58ca 100%);
        box-shadow: 0 4px 12px rgba(13,110,253,0.07);
    }
    .card {
        animation: fadeIn 0.7s cubic-bezier(.4,0,.2,1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px);}
        to { opacity: 1; transform: translateY(0);}
    }
    @media (max-width: 576px) {
        .card { margin: 1rem; }
        .card-header, .card-body { padding: 1rem !important;}
    }
</style>
@endsection
