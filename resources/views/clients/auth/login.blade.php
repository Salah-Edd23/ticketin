@extends('clients.layout')

@section('content')
<div class="container py-5 d-flex justify-content-center align-items-center" style="min-height: 85vh;">
    <div class="card shadow-lg border-0 p-5" style="width: 100%; max-width: 480px; border-radius: 18px;">
        <h4 class="text-center mb-4 fw-bold">🎫 Connexion à votre compte</h4>

        @if (session('error'))
            <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold">Adresse Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" id="email" class="form-control border-start-0" placeholder="exemple@mail.com" required value="{{ old('email') }}">
                </div>
            </div>

            {{-- Mot de passe + Afficher le mot de passe --}}
            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Mot de passe</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" id="password" class="form-control border-start-0" placeholder="••••••••" required>
                </div>
                <div class="form-check mt-2">
                    <input type="checkbox" class="form-check-input" id="showPassword" onclick="togglePassword()">
                    <label class="form-check-label small" for="showPassword">Afficher le mot de passe</label>
                </div>
            </div>

            {{-- Bouton --}}
            <button type="submit" class="btn btn-primary w-100 fw-semibold rounded-pill mt-2">
                <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">Vous n’avez pas de compte ? 
                <a href="{{ route('client.register') }}" class="text-decoration-none fw-semibold">Inscription</a>
            </small>
        </div>
    </div>
</div>

{{-- Script mot de passe --}}
<script>
    function togglePassword() {
        const passwordInput = document.getElementById("password");
        passwordInput.type = passwordInput.type === "password" ? "text" : "password";
    }
</script>
@endsection
