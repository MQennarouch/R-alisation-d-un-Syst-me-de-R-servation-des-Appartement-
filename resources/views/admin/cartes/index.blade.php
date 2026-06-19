@extends('layouts.admin')

@section('title', "Mots de passe")

@section('content')

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i> Liste des mots de passe</h5>
        <span class="badge bg-light text-dark">{{ $cartes->count() }} mdp</span>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Mot de passe</th>
                    <th>Statut</th>
                    <th>Utilisé par</th>
                    <th>Date création</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cartes as $carte)
                <tr>
                    <td>{{ $carte->id }}</td>
                    <td>
                        <span class="fw-bold font-monospace text-primary">
                            {{ $carte->code_abonnement }}
                        </span>
                    </td>
                    <td>
                        @if($carte->statut === 'disponible')
                            <span class="badge bg-success">Disponible</span>
                        @else
                            <span class="badge bg-danger">Utilisé</span>
                        @endif
                    </td>
                    <td>
                        @if($carte->user)
                            {{ $carte->user->prenom }} {{ $carte->user->nom }}
                            <br>
                            <small class="text-muted">{{ $carte->user->matricule }}</small>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td>
                        <small>{{ $carte->created_at->format('d/m/Y H:i') }}</small>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        <i class="fas fa-key fa-2x mb-2 d-block"></i>
                        Aucun code
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection