@extends('layouts.dashboard')
@section('title', 'Détail de l\'événement')

@section('content')
<div class="container py-5">

  <!-- Bouton retour -->
  <div class="mb-4">
    <a href="{{ route('events.index') }}" class="btn btn-outline-secondary rounded-pill">
      <i class="bi bi-arrow-left"></i> Retour à la liste
    </a>
  </div>

  <!-- DÉTAIL DE L'ÉVÉNEMENT -->
  <div class="card shadow-sm mb-5">
    <div class="row g-0">
      <!-- Colonne image -->
      <div class="col-md-5">
        @if($event->image && file_exists(public_path('storage/' . $event->image)))
          <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->titre }}" class="img-fluid w-100 h-100 object-fit-cover">
        @else
          <img src="https://via.placeholder.com/600x400?text=Pas+d'image" class="img-fluid w-100 h-100 object-fit-cover" alt="placeholder">
        @endif
      </div>

      <!-- Colonne infos -->
      <div class="col-md-7">
        <div class="card-body p-4">
          <h2 class="fw-bold text-primary mb-3">{{ $event->titre }}</h2>
          <p class="text-muted mb-4">{{ $event->description ?? 'Pas de description disponible.' }}</p>

          <ul class="info-list list-unstyled mb-4">
            <li class="mb-2"><strong>📍 Lieu :</strong> {{ $event->lieu }}</li>
            <li class="mb-2"><strong>📅 Date :</strong> {{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</li>
            <li class="mb-2"><strong>💰 Prix de base :</strong> {{ number_format($event->prix, 2, ',', ' ') }} MAD</li>
            <li><strong>🎟️ Places :</strong> {{ $event->places_disponibles }}</li>
          </ul>

          <div class="d-flex gap-3">
            <a href="{{ route('events.edit', $event) }}" class="btn btn-warning">
              <i class="bi bi-pencil-square"></i> Modifier
            </a>
            <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash"></i> Supprimer
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- SECTION BILLETS --}}
  @if($event->billets && $event->billets->count())
    <div class="card shadow-sm">
      <div class="card-header bg-success text-white">
        <h5 class="mb-0">🎟️ Types de billets</h5>
      </div>
      <div class="card-body p-0">
        <div class="table-responsive">
          <table class="table table-bordered table-hover text-center align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Type</th>
                <th>Prix</th>
                <th>Places</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($event->billets as $billet)
                <tr>
                  <td>{{ ucfirst($billet->type_billet) }}</td>
                  <td>{{ number_format($billet->prix, 2, ',', ' ') }} MAD</td>
                  <td>{{ $billet->places_disponibles }}</td>
                  <td>
                    <span class="badge 
                      {{ $billet->statut === 'disponible' ? 'bg-success' : 'bg-danger' }}">
                      {{ ucfirst($billet->statut) }}
                    </span>
                  </td>
                  <td>
                    <a href="{{ route('billets.edit', [$event, $billet]) }}" 
                       class="btn btn-sm btn-outline-primary">
                      <i class="bi bi-pencil-square"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif

</div>
@endsection
