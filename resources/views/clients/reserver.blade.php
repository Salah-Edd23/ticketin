@extends('clients.layout')

@section('content')
<div class="container py-5">
    <div class="row g-5 align-items-start">

        {{-- ✅ Colonne gauche : résumé événement --}}
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <img src="{{ asset('storage/' . $evenement->image) }}" 
                     class="card-img-top" 
                     style="height: 300px; object-fit: cover;" 
                     alt="Image événement">

                <div class="card-body">
                    <h4 class="fw-bold text-primary mb-3">{{ $evenement->titre }}</h4>
                    <p class="mb-2"><i class="bi bi-calendar-event me-2"></i><strong>Date :</strong> {{ \Carbon\Carbon::parse($evenement->date)->format('d/m/Y') }}</p>
                    <p class="mb-2"><i class="bi bi-geo-alt me-2"></i><strong>Lieu :</strong> {{ $evenement->lieu }}</p>
                    <p class="mb-2"><i class="bi bi-tag me-2"></i><strong>Prix par billet :</strong> {{ number_format($evenement->prix, 2) }} MAD</p>
                    <p class="mb-2"><i class="bi bi-people me-2"></i><strong>Places disponibles :</strong> {{ $evenement->places_disponibles ?? 'Non défini' }}</p>
                    <hr>
                    <p class="text-muted">{{ $evenement->description }}</p>
                </div>
            </div>
        </div>

        {{-- ✅ Colonne droite : formulaire Stripe --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body p-4">
                    <h4 class="fw-bold text-center mb-4">📝 Réservez vos places</h4>

                    @if (session('success'))
                        <div class="alert alert-success text-center">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('paiement.checkout', $evenement->id) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="nombre_places">Nombre de billets</label>
                            <input type="number" name="nombre_places_visible" id="nombre_places" class="form-control" min="1" max="{{ $evenement->places_disponibles ?? 10 }}" required>
                            <input type="hidden" name="nombre_places" id="nombre_places_hidden">
                        </div>

                        <div class="mb-4">
                            <label for="total">Montant total</label>
                            <input type="text" id="total" class="form-control bg-light" readonly>
                        </div>

                        <button type="submit" class="btn w-100 text-white fw-bold py-3 rounded-3" style="background-color: #5D3FD3;">
                            💳 Procéder au paiement
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- ✅ Script JS pour calcul dynamique du montant total --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const quantiteInput = document.getElementById('nombre_places');
        const totalInput = document.getElementById('total');
        const hiddenInput = document.getElementById('nombre_places_hidden');
        const prix = {{ $evenement->prix }};

        function updateTotal() {
            const qte = parseInt(quantiteInput.value) || 0;
            totalInput.value = (qte * prix).toFixed(2) + ' MAD';
            hiddenInput.value = qte;
        }

        quantiteInput.addEventListener('input', updateTotal);
        updateTotal(); // initialisation
    });
</script>
@endsection
