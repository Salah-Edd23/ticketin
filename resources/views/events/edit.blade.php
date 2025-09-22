@extends('layouts.dashboard')
@section('title', "Modifier l'événement")

@section('content')
<div class="container py-4">
  <a href="{{ route('events.index') }}" class="btn btn-outline-secondary mb-4 rounded-pill">
    <i class="bi bi-arrow-left"></i> Retour
  </a>

  <div class="form-section mb-5">
    <h2 class="mb-4">📝 Modifier l'événement</h2>

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('events.update', $event) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="row g-3">
        <div class="col-md-6">
          <label for="titre" class="form-label">Titre *</label>
          <input type="text" id="titre" name="titre" class="form-control" value="{{ old('titre', $event->titre) }}" required>
        </div>
        <div class="col-md-6">
          <label for="lieu" class="form-label">Lieu *</label>
          <input type="text" id="lieu" name="lieu" class="form-control" value="{{ old('lieu', $event->lieu) }}" required>
        </div>
        <div class="col-md-4">
          <label for="date" class="form-label">Date *</label>
          <input type="date" id="date" name="date" class="form-control" value="{{ old('date', \Carbon\Carbon::parse($event->date)->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-4">
          <label for="prix" class="form-label">Prix (MAD) *</label>
          <input type="number" step="0.01" id="prix" name="prix" class="form-control" value="{{ old('prix', $event->prix) }}" required>
        </div>
        <div class="col-md-4">
          <label for="places_disponibles" class="form-label">Places disponibles *</label>
          <input type="number" min="0" id="places_disponibles" name="places_disponibles" class="form-control" value="{{ old('places_disponibles', $event->places_disponibles) }}" required>
        </div>
        <div class="col-12">
          <label for="description" class="form-label">Description</label>
          <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $event->description) }}</textarea>
        </div>
        <div class="mb-3">
    <label for="categorie_id" class="form-label">Catégorie</label>
    <select name="categorie_id" id="categorie_id" class="form-select">
        <option value="">-- Choisir une catégorie --</option>
        @foreach ($categories as $categorie)
            <option value="{{ $categorie->id }}"
                {{ old('categorie_id', $event->categorie_id) == $categorie->id ? 'selected' : '' }}>
                {{ $categorie->nom }}
            </option>
        @endforeach
    </select>
</div>

        <div class="col-12">
          <label for="image" class="form-label">Image (optionnel)</label>
          @if($event->image)
            <div class="mb-2">
              <img src="{{ asset('storage/' . $event->image) }}" alt="Image actuelle" height="100">
            </div>
          @endif
          <input type="file" id="image" name="image" class="form-control">
          <small class="text-muted">Laissez vide pour conserver l'image actuelle.</small>
        </div>
      </div>

      <button type="submit" class="btn btn-success mt-4">
        <i class="bi bi-check-circle"></i> Enregistrer les modifications
      </button>
    </form>
  </div>

  {{-- Liste billets --}}
  <div class="table-section mb-5">
    <h3 class="mb-4">🎟️ Billets associés</h3>

    @if($event->billets->count())
      <table class="table table-striped table-hover">
        <thead class="table-dark">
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
              <td><span class="badge bg-secondary">{{ ucfirst($billet->statut) }}</span></td>
              <td>
                <a href="{{ route('billets.edit', [$event->id, $billet->id]) }}" class="btn btn-sm btn-outline-warning me-1">
                  <i class="bi bi-pencil-square"></i>
                </a>
                <form action="{{ route('billets.destroy', [$event->id, $billet->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i>
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p class="text-muted">Aucun billet enregistré pour cet événement.</p>
    @endif
  </div>

  {{-- Ajout billet --}}
  <div class="add-billet-section">
    <h3 class="mb-4">➕ Ajouter un billet</h3>
    <form action="{{ route('billets.store', $event) }}" method="POST">
      @csrf
      <div class="row g-3">
        <div class="col-md-4">
          <label for="type_billet" class="form-label">Type *</label>
          <select id="type_billet" name="type_billet" class="form-select" required>
            <option value="" disabled selected>Choisir un type</option>
            <option value="standard">Standard</option>
            <option value="vip">VIP</option>
            <option value="premium">Premium</option>
          </select>
        </div>
        <div class="mb-3">



</div>

        <div class="col-md-4">
          <label for="prix" class="form-label">Prix (MAD) *</label>
          <input type="number" step="0.01" name="prix" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label for="places_disponibles" class="form-label">Places disponibles *</label>
          <input type="number" min="0" name="places_disponibles" class="form-control" required>
        </div>
      </div>
      <button type="submit" class="btn btn-primary mt-4">
        <i class="bi bi-plus-circle"></i> Ajouter
      </button>
    </form>
  </div>
</div>
@endsection
