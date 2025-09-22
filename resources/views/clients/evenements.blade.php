@extends('clients.layout')

@section('content')
<div class="container py-5">

    {{-- ✅ Titre --}}
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark display-5">
            🎫 Tous les événements
        </h2>
        <p class="text-muted">Découvrez les événements par catégorie et réservez votre place.</p>
    </div>

    {{-- ✅ Menu Catégories --}}
    <div class="mb-5 text-center">
        <strong class="d-block mb-3 fs-5">Catégories :</strong>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('clients.evenements') }}"
               class="btn btn-outline-dark btn-sm px-4 py-2 rounded-pill shadow-sm">
                Tous
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('clients.evenements.categorie', ['id' => $cat->id]) }}"
                   class="btn btn-outline-primary btn-sm px-4 py-2 rounded-pill shadow-sm">
                    {{ ucfirst($cat->nom) }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- ✅ Liste des événements --}}
    <div class="row">
        @forelse($evenements as $evenement)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="event-card h-100 position-relative rounded-4 overflow-hidden">
                    {{-- Image avec effet zoom --}}
                    <div class="event-img-wrap">
                        <img src="{{ asset('storage/' . $evenement->image) }}"
                             alt="{{ $evenement->titre }}"
                             class="img-fluid">
                        <div class="event-gradient"></div>
                        <span class="event-category badge fs-6 px-3 py-2">
                            {{ $evenement->categorie->nom ?? 'Non spécifiée' }}
                        </span>
                    </div>

                    {{-- Contenu principal --}}
                    <div class="event-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="event-title fw-bold mb-2">{{ $evenement->titre }}</h5>
                            <p class="event-info small text-uppercase mb-3">
                                <i class="bi bi-geo-alt-fill me-1"></i>{{ $evenement->lieu }}<br>
                                <i class="bi bi-calendar-date me-1"></i>{{ \Carbon\Carbon::parse($evenement->date)->format('d M Y') }}
                            </p>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="event-price fw-semibold">
                                {{ number_format($evenement->prix, 2) }} MAD
                            </span>
                            <a href="{{ route('clients.evenement_detail', $evenement->id) }}"
                               class="btn btn-sm event-btn rounded-pill d-flex align-items-center gap-1">
                                Réserver <i class="bi bi-arrow-right-circle-fill"></i>
                            </a>
                        </div>
                    </div>

                    {{-- Badge "À venir" --}}
                    @if(\Carbon\Carbon::parse($evenement->date)->isFuture())
                        <div class="event-badge-upcoming">
                            À venir
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-muted text-center">Aucun événement trouvé.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- ✅ Styles améliorés --}}
<style>
    /* Conteneur global des cartes */
    .event-card {
        background: #ffffff;
        border-radius: 1.5rem;
        box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08), 0 2px 8px rgba(0, 0, 0, 0.04);
        overflow: hidden;
        position: relative;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .event-card:hover {
        transform: translateY(-6px) scale(1.02);
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12), 0 4px 12px rgba(0, 0, 0, 0.06);
        z-index: 2;
    }

    /* Enveloppe de l'image avec overflow */
    .event-img-wrap {
        position: relative;
        height: 220px;
        overflow: hidden;
    }
    .event-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .event-card:hover .event-img-wrap img {
        transform: scale(1.08);
    }

    /* Gradient sombre en bas de l'image */
    .event-gradient {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 60%;
        background: linear-gradient(180deg, transparent 0%, rgba(0, 0, 0, 0.5) 100%);
        pointer-events: none;
    }

    /* Badge catégorie en surimpression */
    .event-category {
        position: absolute;
        bottom: 12px;
        left: 12px;
        background: rgba(33, 150, 243, 0.85);
        color: #fff;
        border-radius: 1.2rem;
        padding: 0.4rem 0.8rem;
        font-weight: 600;
        box-shadow: 0 2px 12px rgba(33, 150, 243, 0.3);
        z-index: 2;
        text-transform: uppercase;
    }

    /* Corps de la carte */
    .event-body {
        background: #f8f9fa;
        border-bottom-left-radius: 1.5rem;
        border-bottom-right-radius: 1.5rem;
    }
    .event-title {
        color: #2196f3;
        font-size: 1.25rem;
        transition: color 0.3s ease;
    }
    .event-card:hover .event-title {
        color: #0d47a1;
    }
    .event-info i {
        color: #2196f3;
        vertical-align: -0.05rem;
    }
    .event-info {
        color: #555;
        line-height: 1.4;
    }

    /* Prix */
    .event-price {
        background: linear-gradient(90deg, #21ffd5, #2196f3 90%);
        color: #08557b;
        padding: 0.3rem 0.6rem;
        border-radius: 1rem;
        box-shadow: 0 2px 12px rgba(33, 150, 243, 0.2);
        font-size: 1rem;
        font-weight: 600;
    }

    /* Bouton Réserver */
    .event-btn {
        background: #fff;
        border: 2px solid #2196f3;
        color: #2196f3;
        padding: 0.4rem 1rem;
        transition: background 0.3s ease, color 0.3s ease, box-shadow 0.3s ease;
    }
    .event-btn:hover {
        background: linear-gradient(90deg, #2196f3 20%, #21ffd5 100%);
        color: #fff !important;
        box-shadow: 0 4px 20px rgba(33, 150, 243, 0.3);
        transform: translateY(-2px) scale(1.03);
    }
    .event-btn i {
        transition: transform 0.25s ease, color 0.25s ease;
    }
    .event-btn:hover i {
        transform: translateX(4px) scale(1.1) rotate(10deg);
        color: #fff;
    }

    /* Badge "À venir" */
    .event-badge-upcoming {
        position: absolute;
        top: 12px;
        left: 12px;
        background: #ff5722;
        color: #fff;
        padding: 0.35rem 0.75rem;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 1rem;
        box-shadow: 0 2px 12px rgba(255, 87, 34, 0.3);
        text-transform: uppercase;
        z-index: 3;
    }

    /* Responsive tweaks */
    @media (max-width: 767px) {
        .event-img-wrap {
            height: 180px;
        }
        .event-title {
            font-size: 1.1rem;
        }
    }
</style>
@endsection
