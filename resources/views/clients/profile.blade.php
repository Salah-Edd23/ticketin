@extends('clients.layout')

@section('content')
<div class="container mt-5" style="max-width: 700px;">

    {{-- 🔙 Bouton de retour --}}
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary mb-4">
        ⬅ Retour
    </a>

    <div class="card shadow rounded-4">
        <div class="card-body p-4">
            <h3 class="mb-4 text-center fw-bold text-primary">
                📝 Modifier mes informations
            </h3>

            @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('client.profile.update') }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">👤 Nom</label>
                        <input type="text" name="nom" class="form-control" value="{{ $client->nom }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">👤 Prénom</label>
                        <input type="text" name="prenom" class="form-control" value="{{ $client->prenom }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">🪪 CIN</label>
                        <input type="text" name="cin" class="form-control" value="{{ $client->cin }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">🏙️ Ville</label>
                        <input type="text" name="ville" class="form-control" value="{{ $client->ville }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">📧 Email</label>
                        <input type="email" name="email" class="form-control" value="{{ $client->email }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">🔑 Nouveau mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="Laisser vide pour ne pas changer">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">🔁 Confirmation mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                    <div class="col-12 mt-3">
                        <button class="btn btn-primary w-100 fw-bold py-2">
                            💾 Enregistrer les modifications
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
