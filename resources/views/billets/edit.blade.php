@extends('layouts.dashboard')
@section('title', 'Modifier le billet')

@section('content')
<div class="container py-5">
  <a href="{{ route('events.edit', $event) }}" class="btn btn-outline-secondary mb-4">
    <i class="bi bi-arrow-left"></i> Retour
  </a>

  <div class="bg-white p-4 shadow rounded">
    <h2 class="mb-4">Modifier le billet</h2>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('billets.update', [$event->id, $billet->id]) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="type_billet" class="form-label">Type</label>
        <select id="type_billet" name="type_billet" class="form-select" required>
          <option value="standard" {{ old('type_billet', $billet->type_billet) == 'standard' ? 'selected' : '' }}>Standard</option>
          <option value="vip" {{ old('type_billet', $billet->type_billet) == 'vip' ? 'selected' : '' }}>VIP</option>
          <option value="premium" {{ old('type_billet', $billet->type_billet) == 'premium' ? 'selected' : '' }}>Premium</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="prix" class="form-label">Prix (MAD)</label>
        <input type="number" id="prix" name="prix" class="form-control" value="{{ old('prix', $billet->prix) }}" step="0.01" required />
      </div>

      <div class="mb-3">
        <label for="places_disponibles" class="form-label">Places disponibles</label>
        <input type="number" id="places_disponibles" name="places_disponibles" class="form-control" value="{{ old('places_disponibles', $billet->places_disponibles) }}" required />
      </div>

      <div class="mb-3">
        <label for="statut" class="form-label">Statut</label>
        <select id="statut" name="statut" class="form-select" required>
          <option value="disponible" {{ old('statut', $billet->statut) == 'disponible' ? 'selected' : '' }}>Disponible</option>
          <option value="quantite_limitee" {{ old('statut', $billet->statut) == 'quantite_limitee' ? 'selected' : '' }}>Quantité limitée</option>
          <option value="presque_complet" {{ old('statut', $billet->statut) == 'presque_complet' ? 'selected' : '' }}>Presque complet</option>
          <option value="complet" {{ old('statut', $billet->statut) == 'complet' ? 'selected' : '' }}>Complet</option>
          <option value="liste_attente" {{ old('statut', $billet->statut) == 'liste_attente' ? 'selected' : '' }}>Liste d'attente</option>
          <option value="vente_terminee" {{ old('statut', $billet->statut) == 'vente_terminee' ? 'selected' : '' }}>Vente terminée</option>
          <option value="bientot_disponible" {{ old('statut', $billet->statut) == 'bientot_disponible' ? 'selected' : '' }}>Bientôt disponible</option>
          <option value="reporte" {{ old('statut', $billet->statut) == 'reporte' ? 'selected' : '' }}>Reporté</option>
          <option value="annule" {{ old('statut', $billet->statut) == 'annule' ? 'selected' : '' }}>Annulé</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary px-5">
        <i class="bi bi-check-circle"></i> Mettre à jour
      </button>
    </form>
  </div>
</div>
@endsection
