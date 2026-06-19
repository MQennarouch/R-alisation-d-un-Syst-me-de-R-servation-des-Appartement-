@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

<div class="row g-4 mb-4">

    {{-- Employés --}}
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div class="text-primary mb-2">
                <i class="fas fa-users fa-2x"></i>
            </div>
            <h3 class="fw-bold text-primary">{{ $stats['total_users'] }}</h3>
            <p class="text-muted mb-0 small">Employés</p>
        </div>
    </div>

    {{-- Appartements --}}
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div class="text-success mb-2">
                <i class="fas fa-home fa-2x"></i>
            </div>
            <h3 class="fw-bold text-success">{{ $stats['total_appartements'] }}</h3>
            <p class="text-muted mb-0 small">Appartements</p>
        </div>
    </div>

    {{-- Offres ouvertes --}}
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div class="text-info mb-2">
                <i class="fas fa-calendar-alt fa-2x"></i>
            </div>
            <h3 class="fw-bold text-info">{{ $stats['offres_ouvertes'] }}</h3>
            <p class="text-muted mb-0 small">Offres ouvertes</p>
        </div>
    </div>

    {{-- Réservations validées --}}
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div class="text-warning mb-2">
                <i class="fas fa-book fa-2x"></i>
            </div>
            <h3 class="fw-bold text-warning">{{ $stats['reservations_validees'] }}</h3>
            <p class="text-muted mb-0 small">Réservations</p>
        </div>
    </div>

    {{-- Demandes en attente --}}
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div class="text-danger mb-2">
                <i class="fas fa-hourglass-half fa-2x"></i>
            </div>
            <h3 class="fw-bold text-danger">{{ $stats['demandes_en_attente'] }}</h3>
            <p class="text-muted mb-0 small">Demandes</p>
        </div>
    </div>

    {{-- Liste d'attente --}}
    <div class="col-md-4 col-lg-2">
        <div class="card text-center p-3">
            <div class="text-secondary mb-2">
                <i class="fas fa-clock fa-2x"></i>
            </div>
            <h3 class="fw-bold text-secondary">{{ $stats['liste_attente'] }}</h3>
            <p class="text-muted mb-0 small">Liste attente</p>
        </div>
    </div>

</div>

{{-- Raccourcis --}}
<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-bolt text-warning me-2"></i> Actions rapides
            </h5>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('admin.appartements.create') }}" class="btn btn-outline-primary">
                    <i class="fas fa-plus me-2"></i> Ajouter un appartement
                </a>
                <a href="{{ route('admin.offres.create') }}" class="btn btn-outline-success">
                    <i class="fas fa-calendar-plus me-2"></i> Publier une offre
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-info">
                    <i class="fas fa-users me-2"></i> Gérer les employés
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">
                <i class="fas fa-info-circle text-primary me-2"></i> Résumé
            </h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Offres ouvertes</span>
                    <span class="badge bg-info">{{ $stats['offres_ouvertes'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Demandes en attente</span>
                    <span class="badge bg-danger">{{ $stats['demandes_en_attente'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Liste d'attente</span>
                    <span class="badge bg-secondary">{{ $stats['liste_attente'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Réservations validées</span>
                    <span class="badge bg-success">{{ $stats['reservations_validees'] }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>

@endsection