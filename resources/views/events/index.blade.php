@extends('layouts.dashboard')

@section('title', 'Liste des événements')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">🎫 Événements disponibles</h2>
    <a href="{{ route('events.create') }}" class="btn btn-primary add-btn shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Ajouter un événement
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success shadow-sm rounded text-center">{{ session('success') }}</div>
@endif

@if($events->isEmpty())
    <div class="alert alert-info text-center shadow-sm">Aucun événement pour le moment.</div>
@else
    <div class="table-container bg-white p-4 rounded-4 shadow-sm animate__animated animate__fadeIn">
        <div class="table-responsive">
            <table id="eventsTable" class="table table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Lieu</th>
                        <th>Date</th>
                        <th>Places</th>
                        <th>Prix</th>
                        <th>Billet</th>
                        <th>Image</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($events as $event)
                    <tr>
                        <td class="text-center">{{ $event->id }}</td>
                        <td>{{ $event->titre }}</td>
                        <td>{{ $event->lieu }}</td>
                        <td class="text-center">{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</td>
                        <td class="text-center">{{ $event->places_disponibles }}</td>
                        <td class="text-end">{{ number_format($event->prix, 2, ',', ' ') }} MAD</td>
                        <td class="text-center">
                            <span class="badge bg-secondary">{{ ucfirst($event->type_billet) }}</span>
                        </td>
                        <td class="text-center">
                            @if($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" class="table-img" alt="img">
                            @else
                                <span class="text-muted">Aucune</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('events.show', $event) }}" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('events.edit', $event) }}" class="btn btn-sm btn-outline-warning" data-bs-toggle="tooltip" title="Modifier">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('events.destroy', $event) }}" method="POST" class="d-inline" onsubmit="return confirm('Confirmer la suppression ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" data-bs-toggle="tooltip" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

{{-- Styles personnalisés --}}
<style>
    .table-container {
        border-radius: 1rem;
    }

    .table-hover tbody tr:hover {
        background-color: #f1f5f9;
    }

    .table-img {
        height: 50px;
        width: 50px;
        object-fit: cover;
        border-radius: 10px;
        transition: transform 0.2s ease-in-out;
    }

    .table-img:hover {
        transform: scale(1.1);
    }

    .add-btn {
        border-radius: 30px;
        font-weight: 600;
    }

    .btn-group .btn {
        transition: all 0.3s ease;
    }

    .btn-group .btn:hover {
        transform: scale(1.1);
    }
</style>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#eventsTable').DataTable({
            responsive: true,
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.5/i18n/fr-FR.json"
            },
            columnDefs: [
                { orderable: false, targets: [7, 8] }
            ]
        });

        // Activer les tooltips Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        tooltipTriggerList.forEach(function (tooltipTriggerEl) {
            new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
</script>
@endsection
