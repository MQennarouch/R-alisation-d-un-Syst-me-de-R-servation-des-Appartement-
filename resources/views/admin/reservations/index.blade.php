@extends('layouts.admin')

@section('title', 'Réservations')

@section('content')

<div class="card">
    <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-book me-2"></i> Liste des Réservations</h5>
        <span class="badge bg-dark">{{ $reservations->total() }} réservations</span>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Employé</th>
                    <th>Appartement</th>
                    <th>Période</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->id }}</td>
                    <td>
                        <span class="fw-semibold">
                            {{ $reservation->user->prenom }} {{ $reservation->user->nom }}
                        </span>
                        <br>
                        <small class="text-muted">{{ $reservation->user->matricule }}</small>
                    </td>
                    <td>
                        {{ $reservation->offre->appartement->nom ?? '—' }}
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-map-marker-alt text-danger"></i>
                            {{ $reservation->offre->appartement->ville ?? '—' }}
                        </small>
                    </td>
                    <td>
                        <small>
                            {{ \Carbon\Carbon::parse($reservation->offre->date_debut)->format('d/m/Y') }}
                            →
                            {{ \Carbon\Carbon::parse($reservation->offre->date_fin)->format('d/m/Y') }}
                        </small>
                    </td>
                    <td class="fw-semibold">{{ number_format($reservation->prix, 2) }} DH</td>
                    <td>
                        @if($reservation->statut === 'validee')
                            <span class="badge bg-success">Validée</span>
                        @else
                            <span class="badge bg-danger">Annulée</span>
                        @endif
                    </td>
                    <td>
                        <small>{{ $reservation->created_at->format('d/m/Y') }}</small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="fas fa-book fa-2x mb-2 d-block"></i>
                        Aucune réservation trouvée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $reservations->links() }}
    </div>
</div>

@endsection