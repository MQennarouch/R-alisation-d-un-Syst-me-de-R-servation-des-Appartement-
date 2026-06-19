@extends('layouts.admin')

@section('title', 'Détails employé')

@section('content')

<div class="row g-4">

    {{-- Infos employé --}}
    <div class="col-md-4">
        <div class="card text-center p-4">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                 style="width:80px;height:80px;font-size:32px;">
                {{ strtoupper(substr($user->prenom, 0, 1)) }}
            </div>
            <h5 class="fw-bold">{{ $user->prenom }} {{ $user->nom }}</h5>
            <p class="text-muted mb-1">{{ $user->email }}</p>
            <p class="text-muted mb-3">{{ $user->telephone ?? '—' }}</p>

            <ul class="list-group list-group-flush text-start">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Matricule</span>
                    <span class="badge bg-secondary">{{ $user->matricule }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Échelle</span>
                    <span class="badge bg-primary">{{ $user->echelle }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Rôle</span>
                    <span class="badge bg-info">{{ $user->role }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Inscrit le</span>
                    <span>{{ $user->created_at->format('d/m/Y') }}</span>
                </li>
            </ul>

            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary mt-3">
                <i class="fas fa-arrow-left me-2"></i> Retour
            </a>
        </div>
    </div>

    {{-- Réservations --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-book me-2"></i>
                    Réservations de {{ $user->prenom }}
                </h5>
            </div>
            <div class="card-body">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Appartement</th>
                            <th>Période</th>
                            <th>Prix</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reservations as $reservation)
                        <tr>
                            <td class="fw-semibold">
                                {{ $reservation->offre->appartement->nom ?? '—' }}
                            </td>
                            <td>
                                <small>
                                    {{ \Carbon\Carbon::parse($reservation->offre->date_debut)->format('d/m/Y') }}
                                    →
                                    {{ \Carbon\Carbon::parse($reservation->offre->date_fin)->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>{{ number_format($reservation->prix, 2) }} DH</td>
                            <td>
                                @if($reservation->statut === 'validee')
                                    <span class="badge bg-success">Validée</span>
                                @else
                                    <span class="badge bg-danger">Annulée</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Aucune réservation
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection