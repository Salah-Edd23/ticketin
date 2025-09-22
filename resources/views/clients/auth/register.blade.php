@extends('clients.layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg border-0 rounded-5" style="width: 100%; max-width: 560px;">
        <div class="card-header text-center bg-warning text-white fw-bold fs-4 rounded-top-5 border-0" style="letter-spacing:1px;">
            <i class="bi bi-person-plus-fill me-2"></i>Créer un compte client
        </div>
        <div class="card-body p-5">
            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-4 shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li><i class="bi bi-exclamation-circle-fill me-2"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('client.register') }}" class="row g-4">
                @csrf

                <div class="col-md-6">
                    <label for="nom" class="form-label">Nom</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" id="nom" name="nom" class="form-control rounded-end" required value="{{ old('nom') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="prenom" class="form-label">Prénom</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" id="prenom" name="prenom" class="form-control rounded-end" required value="{{ old('prenom') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="cin" class="form-label">CIN</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-card-text"></i></span>
                        <input type="text" id="cin" name="cin" class="form-control rounded-end" required value="{{ old('cin') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="ville" class="form-label">Ville</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-geo-alt"></i></span>
                        <input type="text" id="ville" name="ville" class="form-control rounded-end" required value="{{ old('ville') }}">
                    </div>
                </div>

                <div class="col-12">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control rounded-end" required value="{{ old('email') }}">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label">Mot de passe</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control rounded-end" required>
                        <button class="btn btn-outline-secondary" type="button" tabindex="-1" onclick="togglePassword('password')">
                            <i class="bi bi-eye-slash" id="eyeIconpassword"></i>
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label">Confirmation du mot de passe</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control rounded-end" required>
                        <button class="btn btn-outline-secondary" type="button" tabindex="-1" onclick="togglePassword('password_confirmation')">
                            <i class="bi bi-eye-slash" id="eyeIconpassword_confirmation"></i>
                        </button>
                    </div>
                </div>

                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-warning fw-bold w-100 rounded-pill py-3 fs-5 shadow">
                        <i class="bi bi-person-check-fill me-2"></i>S'inscrire
                    </button>
                </div>
                <div class="col-12 text-center text-muted mt-2">
                    Déjà un compte ? <a href="{{ route('client.login') }}" class="fw-semibold text-primary">Se connecter</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword(id) {
        const input = document.getElementById(id);
        const icon = document.getElementById('eyeIcon' + id);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        }
    }
</script>
@endsection
