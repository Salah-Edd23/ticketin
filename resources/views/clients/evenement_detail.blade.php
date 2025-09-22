@extends('clients.layout')

@section('content')
<div class="container py-5">

    {{-- ✅ Bloc principal --}}
    <div class="row align-items-start">
        <div class="col-md-6 mb-4">
            <img src="{{ asset('storage/' . $evenement->image) }}" 
                 alt="Image événement" 
                 class="img-fluid rounded-4 shadow" 
                 style="max-height: 420px; width: 100%; object-fit: cover;">
        </div>

        <div class="col-md-6">
            <h2 class="fw-bold mb-3 text-primary">{{ $evenement->titre }}</h2>

            <ul class="list-unstyled mb-4">
                <li class="mb-2">
                    <i class="bi bi-calendar-event text-secondary me-2"></i>
                    <strong>Date :</strong> {{ \Carbon\Carbon::parse($evenement->date)->format('d/m/Y') }}
                </li>
                <li class="mb-2">
                    <i class="bi bi-geo-alt text-secondary me-2"></i>
                    <strong>Lieu :</strong> {{ $evenement->lieu }}
                </li>
                <li class="mb-2">
                    <i class="bi bi-tag text-secondary me-2"></i>
                    <strong>Prix :</strong> {{ number_format($evenement->prix, 2) }} MAD
                </li>
                <li class="mb-2">
                    <i class="bi bi-bookmark text-secondary me-2"></i>
                    <strong>Catégorie :</strong> {{ $evenement->categorie->nom ?? 'Non spécifiée' }}
                </li>
                <li class="mb-2">
                    <i class="bi bi-people text-secondary me-2"></i>
                    <strong>Places restantes :</strong> {{ $evenement->places_disponibles ?? 'Non défini' }}
                </li>
            </ul>

            <hr>

            <p class="mb-4 text-muted" style="line-height: 1.8;">
                {{ $evenement->description }}
            </p>

            {{-- ✅ Bouton Réserver --}}
            <a href="{{ route('client.reserver', $evenement->id) }}" 
               class="btn w-100 d-flex align-items-center justify-content-center gap-2 text-white fw-semibold py-3 px-4 rounded-3"
               style="background-color: #5D3FD3; transition: 0.3s;">
                🎫 Réserver maintenant
            </a>

            {{-- ✅ Partage --}}
            <div class="mt-4 text-center">
                <p class="fw-semibold mb-2">📣 Partager cet événement :</p>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" 
                   target="_blank" class="btn btn-sm btn-outline-primary rounded-pill me-2">
                   <i class="bi bi-facebook"></i> Facebook
                </a>
                <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}" 
                   target="_blank" class="btn btn-sm btn-outline-info rounded-pill me-2">
                   <i class="bi bi-twitter-x"></i> Twitter
                </a>
                <a href="mailto:?subject=Je veux partager cet événement&body={{ urlencode(request()->fullUrl()) }}"
                   class="btn btn-sm btn-outline-dark rounded-pill">
                   <i class="bi bi-envelope"></i> Email
                </a>
            </div>
        </div>
    </div>

    {{-- ✅ Google Map --}}
    <div class="mt-5">
        <h4 class="fw-bold mb-3">📍 Localisation</h4>
        <iframe 
            width="100%" 
            height="300" 
            class="rounded-4 border w-100"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps?q={{ urlencode($evenement->lieu) }}&output=embed">
        </iframe>
    </div>

    {{-- ✅ Événements similaires --}}
    @if(isset($evenementsSimilaires) && $evenementsSimilaires->isNotEmpty())
        <div class="mt-5">
            <h4 class="fw-bold text-dark mb-3">🎭 Événements similaires</h4>
            <div class="row">
                @foreach($evenementsSimilaires as $event)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card shadow-sm border-0 rounded-3 h-100">
                            <img src="{{ asset('storage/' . $event->image) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
                            <div class="card-body d-flex flex-column">
                                <h6 class="fw-bold">{{ $event->titre }}</h6>
                                <p class="small text-muted mb-2">
                                    📅 {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}<br>
                                    📍 {{ $event->lieu }}
                                </p>
                                <a href="{{ route('clients.evenement_detail', $event->id) }}"
                                   class="btn btn-outline-primary btn-sm rounded-pill mt-auto">
                                   Voir détails
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
