@extends('clients.layout')

@section('content')
<div class="container py-5 text-center">
    <h2 class="mb-4 text-success">Paiement réussi ! 🎉</h2>
    <p>Votre réservation pour <strong>{{ $evenement->titre }}</strong> a été enregistrée avec succès.</p>
    <a href="{{ route('clients.evenements') }}" class="btn btn-primary">Voir d'autres événements</a>
</div>
@endsection
