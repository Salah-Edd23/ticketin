@extends('layouts.dashboard')

@section('title', 'Liste des réservations')

@section('content')
<div class="bg-white shadow rounded-4 p-4 animate__animated animate__fadeIn">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">📋 Toutes les réservations</h3>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary rounded-pill shadow-sm">
      <i class="bi bi-plus-circle me-1"></i> Nouvelle réservation
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success text-center">{{ session('success') }}</div>
  @endif

  @if($reservations->isEmpty())
    <div class="alert alert-info text-center">Aucune réservation enregistrée.</div>
  @else
    <div class="table-responsive rounded-4">
      <table id="reservationsTable" class="table table-striped align-middle table-bordered">
        <thead class="table-dark text-center">
          <tr>
            <th>#</th>
            <th>Client</th>
            <th>Email</th>
            <th>Événement</th>
            <th>Billet</th>
            <th>Quantité</th>
            <th>Prix Total</th>
            <th>Statut</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($reservations as $reservation)
            <tr class="text-center">
              <td>{{ $reservation->id }}</td>
              <td>{{ $reservation->nom_client }}</td>
              <td>{{ $reservation->email_client }}</td>
              <td>{{ $reservation->event->titre ?? 'N/A' }}</td>
              <td>
                <span class="badge bg-secondary">{{ $reservation->billet->type_billet ?? 'N/A' }}</span>
              </td>
              <td>{{ $reservation->nombre_de_billets }}</td>
              <td>{{ number_format($reservation->prix_total, 2, ',', ' ') }} MAD</td>
              <td>
                @if($reservation->status === 'confirmée')
                  <span class="badge bg-success">Confirmée</span>
                @elseif($reservation->status === 'annulée')
                  <span class="badge bg-danger">Annulée</span>
                @else
                  <span class="badge bg-warning text-dark">En attente</span>
                @endif
              </td>
              <td>
                <div class="btn-group btn-group-sm" role="group">
                  <a href="{{ route('reservations.show', $reservation) }}" class="btn btn-outline-primary" data-bs-toggle="tooltip" title="Voir">
                    <i class="bi bi-eye"></i>
                  </a>
                  <a href="{{ route('reservations.ticket.pdf', $reservation) }}" class="btn btn-outline-secondary" data-bs-toggle="tooltip" title="Télécharger PDF">
                    <i class="bi bi-file-earmark-pdf"></i>
                  </a>
                  <a href="{{ route('reservations.print', $reservation->id) }}" target="_blank" class="btn btn-outline-dark" data-bs-toggle="tooltip" title="Imprimer">
                    <i class="bi bi-printer"></i>
                  </a>
                  <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-outline-warning" data-bs-toggle="tooltip" title="Modifier">
                    <i class="bi bi-pencil"></i>
                  </a>
                  <form action="{{ route('reservations.destroy', $reservation) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette réservation ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger" data-bs-toggle="tooltip" title="Supprimer">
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
  @endif
</div>

{{-- Scripts et styles --}}
<style>
  .table th, .table td {
    vertical-align: middle !important;
    white-space: nowrap;
    padding: 1rem;
  }

  .btn-group .btn {
    transition: all 0.2s ease-in-out;
  }

  .btn-group .btn:hover {
    transform: scale(1.1);
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<script>
  $(document).ready(function () {
    $('#reservationsTable').DataTable({
      responsive: true,
      language: {
        url: "//cdn.datatables.net/plug-ins/1.13.5/i18n/fr-FR.json"
      },
      order: [[ 0, 'desc' ]],
      columnDefs: [
        { orderable: false, targets: -1 }
      ]
    });

    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
      new bootstrap.Tooltip(tooltipTriggerEl)
    });
  });
</script>
@endsection
