@extends('layouts.app')

@section('content')
<div class="container">
    <h1>🎛️ Tableau de bord Admin</h1>
    <p>Bienvenue, {{ Auth::user()->name }}</p>
</div>
@endsection
