@extends('layouts.admin')

@section('title', 'Offres de réservation')

@section('content')

<div class="card">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Liste des Offres</h5>
        <a href="{{ route('admin.offres.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus me-1"></i> Nouvelle offre
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Appartement</th>
                    <th>Ville</th>
                    <th>Période</th>
                    <th>Places</th>
                    <th>Prix (≤10)</th>
                    <th>Prix (≥11)</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($offres as $offre)
                <tr>
                    <td>{{ $offre->id }}</td>
                    <td class="fw-semibold">{{ $offre->appartement->nom }}</td>
                    <td><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $offre->appartement->ville }}</td>
                    <td>
                        <small>
                            {{ \Carbon\Carbon::parse($offre->date_debut)->format('d/m/Y') }}
                            →
                            {{ \Carbon\Carbon::parse($offre->date_fin)->format('d/m/Y') }}
                        </small>
                    </td>
                    <td><span class="badge bg-primary">{{ $offre->nombre_places }}personne(s)</span></td>
                    <td>{{ number_format($offre->prix_echelle_inf_10, 2) }} DH</td>
                    <td>{{ number_format($offre->prix_echelle_sup_11, 2) }} DH</td>
                    <td>
                        @if($offre->statut === 'ouverte')
                            <span class="badge bg-success">Ouverte</span>
                        @elseif($offre->statut === 'fermee')
                            <span class="badge bg-warning">Fermée</span>
                        @else
                            <span class="badge bg-danger">Expirée</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.offres.destroy', $offre) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cette offre ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.offres.traiter', $offre) }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-success btn-sm"
                                   onclick="return confirm('Traiter les demandes de cette offre ?')">
                                 <i class="fas fa-cogs"></i> Traiter
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-4">
                        <i class="fas fa-calendar-alt fa-2x mb-2 d-block"></i>
                        Aucune offre trouvée
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $offres->links() }}
    </div>
</div>

@endsection