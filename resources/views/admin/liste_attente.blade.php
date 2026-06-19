@extends('layouts.admin')

@section('title', "Liste d'attente")

@section('content')

<div class="card">
    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-clock me-2"></i> Liste d'attente</h5>
        <span class="badge bg-light text-dark">{{ $liste->total() }} en attente</span>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Employé</th>
                    <th>Appartement</th>
                    <th>Période</th>
                    <th>Échelle</th>
                    <th>Date demande</th>
                </tr>
            </thead>
            <tbody>
                @forelse($liste as $item)
                <tr>
                    <td>
                        <span class="badge bg-secondary fs-6"># {{ $item->position }}</span>
                    </td>
                    <td>
                        <span class="fw-semibold">{{ $item->user->prenom }} {{ $item->user->nom }}</span>
                        <br>
                        <small class="text-muted">{{ $item->user->matricule }}</small>
                    </td>
                    <td>
                        {{ $item->offre->appartement->nom ?? '—' }}
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-map-marker-alt text-danger"></i>
                            {{ $item->offre->appartement->ville ?? '—' }}
                        </small>
                    </td>
                    <td>
                        <small>
                            {{ \Carbon\Carbon::parse($item->offre->date_debut)->format('d/m/Y') }}
                            →
                            {{ \Carbon\Carbon::parse($item->offre->date_fin)->format('d/m/Y') }}
                        </small>
                    </td>
                    <td>
                        <span class="badge bg-primary">Échelle {{ $item->user->echelle }}</span>
                    </td>
                    <td>
                        <small>{{ $item->created_at->format('d/m/Y H:i') }}</small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-clock fa-2x mb-2 d-block"></i>
                        Liste d'attente vide
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $liste->links() }}
    </div>
</div>

@endsection