@extends('clients.layout')

@section('content')
<div class="container">
    <h2 class="mb-4 text-dark fw-bold">🎭 Événements : {{ ucfirst($categorie) }}</h2>

    {{-- Menu catégories --}}
    <div class="mb-4">
        <strong>Catégories :</strong>
        @foreach ($categories as $cat)
            <a href="{{ route('clients.evenements.categorie', ['categorie' => $cat]) }}"
               class="btn btn-outline-primary btn-sm m-1 {{ $cat == ($categorie ?? '') ? 'active' : '' }}">
                {{ ucfirst($cat) }}
            </a>
        @endforeach

        <a href="{{ route('clients.evenements') }}" class="btn btn-outline-dark btn-sm m-1">Tous</a>
    </div>

    {{-- Liste filtrée --}}
    <div class="row">
        @forelse($evenements as $evenement)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-lg rounded-4 overflow-hidden" style="transition: transform 0.3s;">
                    <div style="height: 220px; overflow: hidden;">
                        <img src="{{ asset('storage/' . $evenement->image) }}" 
                             class="w-100 h-100" 
                             style="object-fit: cover;">
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-primary fw-bold">{{ $evenement->titre }}</h5>

                        <p class="text-muted mb-1">
                            📍 <strong>{{ $evenement->lieu }}</strong>
                        </p>
                        <p class="text-muted mb-1">
                            📅 {{ \Carbon\Carbon::parse($evenement->date)->format('d M Y') }}
                        </p>
                        <p class="fw-bold text-success mb-3 fs-5">
                            💸 {{ number_format($evenement->prix, 2) }} MAD
                        </p>

                        <a href="{{ route('clients.evenement_detail', $evenement->id) }}"
                           class="btn btn-outline-primary mt-auto w-100 fw-semibold">
                            🎫 Réserver maintenant
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Aucun événement dans cette catégorie.</p>
        @endforelse
    </div>
</div>

<style>
    .card:hover {
        transform: scale(1.02);
    }
</style>
@endsection
