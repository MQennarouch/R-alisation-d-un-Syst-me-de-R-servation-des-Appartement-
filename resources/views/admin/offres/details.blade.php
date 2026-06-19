@extends('layouts.admin')

@section('title', 'Détails offre')

@section('content')

{{-- Info offre --}}
<div class="card mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="fas fa-calendar-alt me-2"></i>
            {{ $offre->appartement->nom }} — {{ $offre->appartement->ville }}
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <strong>Période :</strong><br>
                {{ \Carbon\Carbon::parse($offre->date_debut)->format('d/m/Y') }}
                →
                {{ \Carbon\Carbon::parse($offre->date_fin)->format('d/m/Y') }}
            </div>
            <div class="col-md-3">
                <strong>Places :</strong><br>
                <span class="badge bg-primary">{{ $offre->nombre_places }} restante(s)</span>
            </div>
            <div class="col-md-3">
                <strong>Statut :</strong><br>
                @if($offre->statut === 'ouverte')
                    <span class="badge bg-success">Ouverte</span>
                @elseif($offre->statut === 'fermee')
                    <span class="badge bg-warning">Fermée</span>
                @else
                    <span class="badge bg-danger">Expirée</span>
                @endif
            </div>
            <div class="col-md-3">
                <strong>Date limite :</strong><br>
                {{ $offre->date_limite ? \Carbon\Carbon::parse($offre->date_limite)->format('d/m/Y') : '—' }}
            </div>
        </div>
    </div>
</div>

{{-- Réservations validées --}}
<div class="card mb-4">
    <div class="card-header bg-success text-white d-flex justify-content-between">
        <h5 class="mb-0"><i class="fas fa-check-circle me-2"></i> Réservations validées</h5>
        <span class="badge bg-light text-dark">{{ $reservations->where('statut', 'validee')->count() }}</span>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Matricule</th>
                    <th>Échelle</th>
                    <th>Prix</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservations->where('statut', 'validee') as $reservation)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center"
                                 style="width:35px;height:35px;">
                                {{ strtoupper(substr($reservation->user->prenom, 0, 1)) }}
                            </div>
                            {{ $reservation->user->prenom }} {{ $reservation->user->nom }}
                        </div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $reservation->user->matricule }}</span></td>
                    <td><span class="badge bg-primary">Échelle {{ $reservation->user->echelle }}</span></td>
                    <td>{{ number_format($reservation->prix, 2) }} DH</td>
                    <td><span class="badge bg-success">Validée</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Aucune réservation validée</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Liste d'attente --}}
<div class="card mb-4">
    <div class="card-header bg-warning text-dark d-flex justify-content-between">
        <h5 class="mb-0"><i class="fas fa-clock me-2"></i> Liste d'attente</h5>
        <span class="badge bg-dark">{{ $listeAttente->count() }}</span>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Employé</th>
                    <th>Matricule</th>
                    <th>Échelle</th>
                    <th>Score priorité</th>
                </tr>
            </thead>
            <tbody>
                @forelse($listeAttente as $item)
                <tr>
                    <td><span class="badge bg-warning text-dark fs-6"># {{ $item->position }}</span></td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center"
                                 style="width:35px;height:35px;">
                                {{ strtoupper(substr($item->user->prenom, 0, 1)) }}
                            </div>
                            {{ $item->user->prenom }} {{ $item->user->nom }}
                        </div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $item->user->matricule }}</span></td>
                    <td><span class="badge bg-primary">Échelle {{ $item->user->echelle }}</span></td>
                    <td>
                        @php
                            $demande = $demandes->where('user_id', $item->user_id)->first();
                        @endphp
                        <span class="badge bg-info">{{ $demande ? $demande->score_priorite : '—' }} pts</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Liste d'attente vide</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Demandes refusées --}}
<div class="card mb-4">
    <div class="card-header bg-danger text-white d-flex justify-content-between">
        <h5 class="mb-0"><i class="fas fa-times-circle me-2"></i> Demandes refusées</h5>
        <span class="badge bg-light text-dark">{{ $demandes->where('statut', 'refusee')->count() }}</span>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Employé</th>
                    <th>Matricule</th>
                    <th>Score priorité</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                @forelse($demandes->where('statut', 'refusee') as $demande)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center"
                                 style="width:35px;height:35px;">
                                {{ strtoupper(substr($demande->user->prenom, 0, 1)) }}
                            </div>
                            {{ $demande->user->prenom }} {{ $demande->user->nom }}
                        </div>
                    </td>
                    <td><span class="badge bg-secondary">{{ $demande->user->matricule }}</span></td>
                    <td><span class="badge bg-info">{{ $demande->score_priorite }} pts</span></td>
                    <td><span class="badge bg-danger">Refusée</span></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucune demande refusée</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<a href="{{ route('admin.offres.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left me-2"></i> Retour aux offres
</a>

@endsection