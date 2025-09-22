@extends('clients.layout')

@section('content')

{{-- 🎥 HERO / SLIDER MODERNE --}}
@if($slides->count())
<section class="mb-5 position-relative">
    <div class="swiper mySwiper rounded-4 overflow-hidden shadow-lg">
        <div class="swiper-wrapper">
            @foreach ($slides as $event)
                <div class="swiper-slide position-relative">
                    <a href="{{ route('clients.evenement_detail', $event->id) }}" class="d-block position-relative">
                        <img src="{{ asset('storage/' . $event->image) }}"
                             alt="{{ $event->titre }}"
                             class="w-100"
                             style="height: 400px; object-fit: cover;">

                        {{-- Overlay dégradé --}}
                        <div class="position-absolute top-0 start-0 w-100 h-100"
                             style="background: linear-gradient(to top, rgba(0, 0, 0, 0.7), transparent);"></div>

                        {{-- Texte en bas --}}
                        <div class="position-absolute bottom-0 start-0 w-100 text-white px-5 py-4"
                             style="background: rgba(0, 0, 0, 0.35);">
                            <h3 class="fw-bold mb-1">{{ $event->titre }}</h3>
                            <p class="mb-0 small">
                                📍 {{ $event->lieu }}  |  📅 {{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}
                            </p>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Flèches de navigation --}}
        <div class="swiper-button-prev" style="color: #fff;"></div>
        <div class="swiper-button-next" style="color: #fff;"></div>

        {{-- Pagination centré en bas --}}
        <div class="swiper-pagination mb-3"></div>
    </div>
</section>
@endif

{{-- 🛎️ SERVICES --}}
<section class="text-center mb-5 px-3">
    <h2 class="fw-bold display-5 mb-3">Pourquoi choisir <span class="text-primary">Ticket In</span> ?</h2>
    <p class="text-muted mb-5">Des services pensés pour votre confort et votre confiance.</p>
    
    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="card bg-white rounded-4 shadow-sm h-100 border-0 hover-scale">
                <div class="card-body py-5 text-center">
                    <div class="mb-3">
                        <i class="bi bi-ticket-perforated display-4 text-primary"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">Réservation Express</h5>
                    <p class="text-muted mb-0">Réservez vos places en quelques clics, où que vous soyez.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card bg-white rounded-4 shadow-sm h-100 border-0 hover-scale">
                <div class="card-body py-5 text-center">
                    <div class="mb-3">
                        <i class="bi bi-shield-lock display-4 text-success"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">Paiement Sécurisé</h5>
                    <p class="text-muted mb-0">Vos transactions sont protégées par les meilleurs standards.</p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="card bg-white rounded-4 shadow-sm h-100 border-0 hover-scale">
                <div class="card-body py-5 text-center">
                    <div class="mb-3">
                        <i class="bi bi-clock-history display-4 text-warning"></i>
                    </div>
                    <h5 class="fw-semibold mb-2">Assistance 24h/24</h5>
                    <p class="text-muted mb-0">Notre équipe est disponible jour et nuit pour vous aider.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 💬 AVIS CLIENTS --}}
<section class="bg-light py-5 px-3 mb-5">
    <div class="container text-center">
        <h2 class="fw-bold display-5 mb-3">Ce que nos clients disent <span class="text-primary">✨</span></h2>
        <p class="text-muted mb-5">Votre satisfaction, notre plus grande fierté.</p>

        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card bg-white rounded-4 shadow-sm h-100 border-0 hover-scale">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle display-5 text-primary"></i>
                        </div>
                        <p class="fst-italic text-muted">“Service rapide, interface claire. Réservation en 2 minutes !”</p>
                        <div class="text-warning fs-5 mb-2">★★★★★</div>
                        <div class="fw-semibold">Sarah L.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card bg-white rounded-4 shadow-sm h-100 border-0 hover-scale">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle display-5 text-success"></i>
                        </div>
                        <p class="fst-italic text-muted">“Le suivi e-mail est top. Tout est fluide. Bravo Ticket In !”</p>
                        <div class="text-warning fs-5 mb-2">★★★★★</div>
                        <div class="fw-semibold">Yassine M.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 mx-md-auto">
                <div class="card bg-white rounded-4 shadow-sm h-100 border-0 hover-scale">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            <i class="bi bi-person-circle display-5 text-danger"></i>
                        </div>
                        <p class="fst-italic text-muted">“Billets reçus instantanément. Pratique et fiable.”</p>
                        <div class="text-warning fs-5 mb-2">★★★★☆</div>
                        <div class="fw-semibold">Nora T.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ✉️ NEWSLETTER --}}
<section class="pb-5 px-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 shadow-sm p-5 text-center position-relative hover-scale">
                    {{-- Icône cœur moderne --}}
                    <div class="position-absolute top-0 start-50 translate-middle" style="transform: translate(-50%, -50%);">
                        <i class="bi bi-heart-fill display-2 text-danger"></i>
                    </div>

                    <div class="mt-4">
                        <h3 class="fw-bold mb-3">Rejoignez notre <span class="text-primary">Newsletter</span></h3>
                        <p class="text-muted mb-4">Recevez en avant-première nouveautés, promotions et conseils.</p>
                        
                        {{-- Formulaire fictif --}}
                        <form class="row g-2 justify-content-center">
                            <div class="col-md-8">
                                <input type="email"
                                       class="form-control form-control-lg rounded-pill border-secondary"
                                       placeholder="Votre adresse email" />
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill w-100">
                                    <i class="bi bi-envelope-fill me-2"></i> S’abonner
                                </button>
                            </div>
                        </form>
                        
                        {{-- <small class="d-block text-muted mt-3">* Formulaire non fonctionnel, uniquement visuel.</small> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
  /* Effet léger d’agrandissement au survol */
  .hover-scale:hover {
    transform: scale(1.02);
    transition: transform 0.3s ease-in-out;
  }
</style>
@endpush

@push('scripts')
<script>
  document.addEventListener('DOMContentLoaded', function () {
    new Swiper(".mySwiper", {
      loop: true,
      autoplay: {
        delay: 4500,
        disableOnInteraction: false,
      },
      speed: 700,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
      },
      slidesPerView: 1,
      effect: "slide",
    });
  });
</script>
@endpush
