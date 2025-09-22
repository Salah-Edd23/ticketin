@extends('clients.layout')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- ✅ Sidebar -->
        <div class="col-md-3">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body">
                    <h5 class="mb-3">👤 Bonjour {{ Auth::guard('client')->user()->prenom }}</h5>

                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link text-dark" href="{{ route('client.profile') }}">
                                <i class="bi bi-pencil-square me-1"></i> Modifier mes infos
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link text-dark" href="{{ route('client.reservations') }}">
                                <i class="bi bi-ticket-perforated me-1"></i> Mes réservations
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="btn btn-outline-danger w-100">
                                    <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- ✅ Contenu principal -->
        <div class="col-md-9">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-body text-center">
                    <h1 class="fw-bold">🎫 Bienvenue dans votre espace client</h1>
                    <p class="text-muted mt-2">Gérez vos informations et vos réservations en toute simplicité.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
