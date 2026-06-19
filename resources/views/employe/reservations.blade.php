@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="fas fa-book text-primary me-2"></i> Mes Réservations</h4>
</div>

{{-- Réservations --}}
<div class="card">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Appartement</th>
                    <th>Ville</th>
                    <th>Période</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->id }}</td>
                    <td class="fw-semibold">
                        {{ $reservation->offre->appartement->nom ?? '—' }}
                    </td>
                    <td>
                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                        {{ $reservation->offre->appartement->ville ?? '—' }}
                    </td>
                    <td>
                        <small>
                            {{ \Carbon\Carbon::parse($reservation->offre->date_debut)->format('d/m/Y') }}
                            →
                            {{ \Carbon\Carbon::parse($reservation->offre->date_fin)->format('d/m/Y') }}
                        </small>
                    </td>
                    <td class="fw-semibold text-success">
                        {{ number_format($reservation->prix, 2) }} DH
                    </td>
                    <td>
                        @if($reservation->statut === 'validee')
                            <span class="badge bg-success">Validée</span>
                        @else
                            <span class="badge bg-danger">Annulée</span>
                        @endif
                    </td>
                    <td>
                        @if($reservation->statut === 'validee')
                            <form action="{{ route('reservations.annuler', $reservation) }}"
                                  method="POST"
                                  onsubmit="return confirm('Annuler cette réservation ?')">
                                @csrf
                                <button class="btn btn-danger btn-sm">
                                    <i class="fas fa-times me-1"></i> Annuler
                                </button>
                            </form>
                        @else
                            <span class="text-muted">—</span>
                        @endif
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

{{-- Liste d'attente --}}
@if($listeAttente->count() > 0)
<div class="card mt-4">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="fas fa-clock me-2"></i> En liste d'attente</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Appartement</th>
                    <th>Ville</th>
                    <th>Période</th>
                    <th>Position</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($listeAttente as $item)
                <tr>
                    <td class="fw-semibold">
                        {{ $item->offre->appartement->nom ?? '—' }}
                    </td>
                    <td>
                        <i class="fas fa-map-marker-alt text-danger me-1"></i>
                        {{ $item->offre->appartement->ville ?? '—' }}
                    </td>
                    <td>
                        <small>
                            {{ \Carbon\Carbon::parse($item->offre->date_debut)->format('d/m/Y') }}
                            →
                            {{ \Carbon\Carbon::parse($item->offre->date_fin)->format('d/m/Y') }}
                        </small>
                    </td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            Position # {{ $item->position }}
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            <i class="fas fa-clock me-1"></i> En attente
                        </span>
                    </td>
                    <td>
                        {{-- ✅ Annuler la liste d'attente --}}
                        <form action="{{ route('liste-attente.annuler', $item) }}"
                              method="POST"
                              onsubmit="return confirm('Quitter la liste d\'attente pour cette offre ?')">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-times me-1"></i> Quitter
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection