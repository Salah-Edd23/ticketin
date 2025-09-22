@extends('clients.layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-lg border-0 rounded-5" style="width: 100%; max-width: 540px;">
        <div class="card-header text-center bg-primary text-white fw-bold fs-4 rounded-top-5 border-0" style="letter-spacing:1px;">
            <i class="bi bi-envelope-paper-heart-fill me-2"></i>Contactez-nous
        </div>
        <div class="card-body p-5">

            @if (session('success'))
                <div class="alert alert-success mb-4 rounded-3 text-center">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-4 shadow-sm">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li><i class="bi bi-exclamation-circle-fill me-2"></i>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('clients.contact.send') }}" class="row g-4">
                @csrf

                <div class="col-12">
                    <label for="nom" class="form-label">Nom</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" id="nom" name="nom" class="form-control rounded-end" required value="{{ old('nom') }}">
                    </div>
                </div>
                <div class="col-12">
                    <label for="email" class="form-label">Adresse e-mail</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                        <input type="email" id="email" name="email" class="form-control rounded-end" required value="{{ old('email') }}">
                    </div>
                </div>
                <div class="col-12">
                    <label for="sujet" class="form-label">Sujet</label>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text bg-light"><i class="bi bi-chat-dots"></i></span>
                        <input type="text" id="sujet" name="sujet" class="form-control rounded-end" required value="{{ old('sujet') }}">
                    </div>
                </div>
                <div class="col-12">
                    <label for="message" class="form-label">Votre message</label>
                    <textarea id="message" name="message" class="form-control rounded-4" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <div class="col-12 mt-2">
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold py-3 fs-5 shadow">
                        <i class="bi bi-send me-2"></i>Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
