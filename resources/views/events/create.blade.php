@extends('layouts.dashboard')

@section('title', 'Ajouter un événement')

@section('content')
<div class="bg-white shadow-lg rounded-4 p-5 position-relative" style="max-width: 900px; margin: 30px auto;">
    <a href="{{ route('events.index') }}" class="btn btn-outline-primary rounded-pill mb-4 px-4 py-2 shadow-sm" style="position: absolute; left: 30px; top: 30px;">
        <i class="bi bi-arrow-left"></i> Retour
    </a>

    <h3 class="mb-4 text-primary fw-bold text-center">🎉 Ajouter un nouvel événement</h3>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 mb-4 shadow-sm">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li class="small">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('events.store') }}" method="POST" enctype="multipart/form-data" autocomplete="off">
        @csrf

        <div class="row g-4">
            <div class="col-md-6">
                <label for="titre" class="form-label fw-semibold">Titre <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg rounded-3 shadow-sm" id="titre" name="titre" value="{{ old('titre') }}" required placeholder="Nom de l'événement">
            </div>
            <div class="col-md-6">
                <label for="categorie_id" class="form-label fw-semibold">Catégorie</label>
                <select name="categorie_id" id="categorie_id" class="form-select form-select-lg rounded-3 shadow-sm">
                    <option value="">-- Choisir une catégorie --</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label for="lieu" class="form-label fw-semibold">Lieu <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-lg rounded-3 shadow-sm" id="lieu" name="lieu" value="{{ old('lieu') }}" required placeholder="Adresse ou ville">
            </div>
            <div class="col-md-6">
                <label for="date" class="form-label fw-semibold">Date <span class="text-danger">*</span></label>
                <input type="date" class="form-control form-control-lg rounded-3 shadow-sm" id="date" name="date" value="{{ old('date') }}" required>
            </div>
            <div class="col-md-4">
                <label for="prix" class="form-label fw-semibold">Prix de base (MAD) <span class="text-danger">*</span>
                    <i class="bi bi-info-circle" data-bs-toggle="tooltip" title="Prix du ticket pour une place"></i>
                </label>
                <input type="number" step="0.01" min="0" class="form-control form-control-lg rounded-3 shadow-sm" id="prix" name="prix" value="{{ old('prix') }}" required placeholder="Ex: 200">
            </div>
            <div class="col-md-4">
                <label for="places_disponibles" class="form-label fw-semibold">Places disponibles <span class="text-danger">*</span></label>
                <input type="number" min="1" class="form-control form-control-lg rounded-3 shadow-sm" id="places_disponibles" name="places_disponibles" value="{{ old('places_disponibles') }}" required placeholder="Ex: 100">
            </div>
            <div class="col-md-4">
                <label for="image" class="form-label fw-semibold">Image (optionnel)</label>
                <input type="file" class="form-control form-control-lg rounded-3 shadow-sm" id="image" name="image" accept="image/*">
            </div>
            <div class="col-12">
                <label for="description" class="form-label fw-semibold">Description</label>
                <textarea class="form-control rounded-3 shadow-sm" id="description" name="description" rows="4" placeholder="Décris brièvement l’événement...">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-success btn-lg rounded-pill px-5 mt-4 shadow-sm" style="font-weight:600;">
                <i class="bi bi-check-circle me-2"></i>Enregistrer l’événement
            </button>
        </div>
    </form>
</div>

{{-- Active tooltips (Bootstrap 5) --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endsection
