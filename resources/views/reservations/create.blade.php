@extends('layouts.dashboard')
@section('title', 'Nouvelle réservation')

@section('content')
<div class="bg-white shadow rounded p-4">
  <h5 class="mb-4">Ajouter une nouvelle réservation</h5>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('reservations.store') }}" method="POST">
    @csrf

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Nom du client</label>
        <input type="text" name="nom_client" class="form-control" required>
      </div>
      <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email_client" class="form-control" required>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Événement</label>
        <select name="event_id" id="eventSelect" class="form-select" required>
          <option disabled selected>-- Choisir un événement --</option>
          @foreach($events as $event)
            <option value="{{ $event->id }}">{{ $event->titre }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Billet</label>
        <select name="type_billet" id="billetSelect" class="form-select" required>
          <option disabled selected>-- Choisir un billet --</option>
        </select>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-md-6">
        <label class="form-label">Nombre de billets</label>
        <input type="number" name="nombre_de_billets" class="form-control" required min="1">
      </div>
      <div class="col-md-6">
        <label class="form-label">Statut (optionnel)</label>
        <input type="text" name="status" class="form-control" placeholder="Ex: confirmée, en attente...">
      </div>
    </div>

    <div class="mb-3">
      <label class="form-label">Prix total (MAD)</label>
      <input type="number" name="prix_total" step="0.01" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
      <i class="bi bi-check-circle"></i> Enregistrer la réservation
    </button>
    <a href="{{ route('reservations.index') }}" class="btn btn-secondary ms-2">Annuler</a>
  </form>
</div>

{{-- SCRIPT --}}
<script>
  const billetsParEvent = @json($events->mapWithKeys(fn($e) => [$e->id => $e->billets]));

  const eventSelect = document.getElementById('eventSelect');
  const billetSelect = document.getElementById('billetSelect');

  eventSelect.addEventListener('change', function () {
    const eventId = this.value;
    const billets = billetsParEvent[eventId] || [];

    billetSelect.innerHTML = '<option disabled selected>-- Choisir un billet --</option>';

    if (billets.length === 0) {
      const emptyOption = document.createElement('option');
      emptyOption.disabled = true;
      emptyOption.text = 'Aucun billet disponible pour cet événement';
      billetSelect.appendChild(emptyOption);
    }

    billets.forEach(billet => {
      const option = document.createElement('option');
      option.value = billet.id;
      option.text = `${billet.type_billet} - ${parseFloat(billet.prix).toFixed(2)} MAD (${billet.places_disponibles} places)`;
      billetSelect.appendChild(option);
    });
  });
</script>
@endsection
