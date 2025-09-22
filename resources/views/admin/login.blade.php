@extends($type === 'admin' ? 'admin.layout' : 'clients.layout')

@section('content')
<div class="container mt-5">
    <h3 class="text-center mb-4">
        {{ $type === 'admin' ? '🔐 Connexion Admin' : '👤 Connexion Client' }}
    </h3>

    @if (session('error'))
        <div class="alert alert-danger text-center">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ $type === 'admin' ? route('admin.login') : route('client.login') }}">
        @csrf
        <div class="mb-3">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>
</div>
@endsection
