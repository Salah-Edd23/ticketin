@extends('layouts.dashboard')
@section('title', 'Modifier la réservation')

@section('content')
<div class="card shadow-lg border-0 rounded-4 mx-auto animate__animated animate__fadeIn" style="max-width: 700px;">
    <div class="card-header bg-primary text-white rounded-top-4 d-flex align-items-center gap-3" style="min-height: 65px;">
        <i class="bi bi-pencil-square fs-3"></i>
        <div>
            <h4 class="mb-0">Modifier la réservation</h4>
            <small class="text-white-50">Ajustez les informations et sauvegardez</small>
        </div>
    </div>
    <div class="card-body px-4 py-4">
        @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Veuillez corriger les erreurs :</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('reservations.update', $reservation) }}" method="POST" autocomplete="off">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="bi bi-person-circle me-1 text-primary"></i>Nom du client</label>
                    <input type="text" name="nom_client" class="form-control rounded-pill" value="{{ old('nom_client', $reservation->nom_client) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="bi bi-envelope-at me-1 text-primary"></i>Email</label>
                    <input type="email" name="email_client" class="form-control rounded-pill" value="{{ old('email_client', $reservation->email_client) }}" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="bi bi-calendar-event me-1 text-primary"></i>Événement</label>
                    <select name="event_id" id="eventSelect" class="form-select rounded-pill" required>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ $event->id == $reservation->event_id ? 'selected' : '' }}>
                                {{ $event->titre }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="bi bi-award me-1 text-primary"></i>Billet</label>
                    <select name="type_billet" id="billetSelect" class="form-select rounded-pill" required>
                        <option disabled>-- Choisir un billet --</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="bi bi-ticket-detailed me-1 text-primary"></i>Nombre de billets</label>
                    <input type="number" name="nombre_de_billets" class="form-control rounded-pill" min="1" value="{{ old('nombre_de_billets', $reservation->nombre_de_billets) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold"><i class="bi bi-info-circle me-1 text-primary"></i>Statut</label>
                    <select name="status" class="form-select rounded-pill">
                        <option value="en attente" {{ old('status', $reservation->status) == 'en attente' ? 'selected' : '' }}>En attente</option>
                        <option value="confirmée" {{ old('status', $reservation->status) == 'confirmée' ? 'selected' : '' }}>Confirmée</option>
                        <option value="annulée" {{ old('status', $reservation->status) == 'annulée' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold"><i class="bi bi-cash-coin me-1 text-primary"></i>Prix total (MAD)</label>
                <input type="number" step="0.01" min="0" name="prix_total" class="form-control rounded-pill" value="{{ old('prix_total', $reservation->prix_total) }}" required>
            </div>

            <div class="d-flex flex-wrap gap-2 justify-content-end mt-3">
                <button type="submit" class="btn btn-primary rounded-pill">
                    <i class="bi bi-save"></i> Mettre à jour
                </button>
                <a href="{{ route('reservations.index') }}" class="btn btn-secondary rounded-pill">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .card-header.bg-primary {
        background: linear-gradient(90deg, #0d6efd 80%, #0a58ca 100%);
        box-shadow: 0 4px 12px rgba(13,110,253,0.08);
    }
    .card {
        animation: fadeIn 0.7s cubic-bezier(.4,0,.2,1);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px);}
        to { opacity: 1; transform: translateY(0);}
    }
    .form-control:focus, .form-select:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13,110,253,.2);
    }
    @media (max-width: 576px) {
        .card { margin: 1rem; }
        .card-header, .card-body { padding: 1rem !important;}
    }
</style>

{{-- SCRIPT --}}
<script>
    const billetsParEvent = @json($events->mapWithKeys(fn($e) => [$e->id => $e->billets]));
    const selectedBilletId = {{ $reservation->billet_id ?? 'null' }};

    const eventSelect = document.getElementById('eventSelect');
    const billetSelect = document.getElementById('billetSelect');

    function updateBilletOptions(eventId) {
        const billets = billetsParEvent[eventId] || [];

        billetSelect.innerHTML = '<option disabled selected>-- Choisir un billet --</option>';

        billets.forEach(billet => {
            const option = document.createElement('option');
            option.value = billet.id;
            option.text = `${billet.type_billet} - ${parseFloat(billet.prix).toFixed(2)} MAD (${billet.places_disponibles} places)`;
            if (billet.id === selectedBilletId) {
                option.selected = true;
            }
            billetSelect.appendChild(option);
        });
    }

    // Initialisation au chargement
    updateBilletOptions(eventSelect.value);

    // Mise à jour lors d'un changement d'événement
    eventSelect.addEventListener('change', function () {
        updateBilletOptions(this.value);
    });
</script>
@endsection
