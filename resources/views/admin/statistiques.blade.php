@extends('layouts.admin')

@section('title', 'Statistiques')

@section('content')

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-users fa-2x text-primary mb-2"></i>
            <h3 class="fw-bold text-primary">{{ $stats['total_employes'] }}</h3>
            <p class="text-muted mb-0">Total Employés</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-home fa-2x text-success mb-2"></i>
            <h3 class="fw-bold text-success">{{ $stats['total_appartements'] }}</h3>
            <p class="text-muted mb-0">Appartements</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-check-circle fa-2x text-warning mb-2"></i>
            <h3 class="fw-bold text-warning">{{ $stats['total_reservations'] }}</h3>
            <p class="text-muted mb-0">Réservations validées</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center p-3">
            <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
            <h3 class="fw-bold text-danger">{{ $stats['total_annulations'] }}</h3>
            <p class="text-muted mb-0">Annulations</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i> Réservations par mois</h5>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Mois</th>
                    <th>Nombre de réservations</th>
                </tr>
            </thead>
            <tbody>
                @php
                $mois = ['', 'Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin',
                         'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
                @endphp
                @forelse($stats['reservations_par_mois'] as $stat)
                <tr>
                    <td>{{ $mois[$stat->mois] }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height: 20px;">
                                <div class="progress-bar bg-primary"
                                     style="width: {{ $stat->total * 10 }}%">
                                </div>
                            </div>
                            <span class="badge bg-primary">{{ $stat->total }}</span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="2" class="text-center text-muted py-3">
                        Aucune donnée disponible
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection