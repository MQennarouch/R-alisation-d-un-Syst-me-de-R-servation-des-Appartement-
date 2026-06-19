@extends('layouts.app')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i> Mon Profil</h5>
            </div>
            <div class="card-body p-4 text-center">

                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3"
                     style="width:80px;height:80px;font-size:32px;">
                    {{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}
                </div>

                <h4 class="fw-bold">
                    {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                </h4>
                <p class="text-muted">{{ auth()->user()->email }}</p>

                <ul class="list-group list-group-flush text-start mt-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <span><i class="fas fa-id-card text-primary me-2"></i> Matricule</span>
                        <span class="badge bg-secondary">{{ auth()->user()->matricule }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><i class="fas fa-layer-group text-primary me-2"></i> Échelle</span>
                        <span class="badge bg-primary">{{ auth()->user()->echelle }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><i class="fas fa-phone text-primary me-2"></i> Téléphone</span>
                        <span>{{ auth()->user()->telephone ?? '—' }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span><i class="fas fa-calendar text-primary me-2"></i> Inscrit le</span>
                        <span>{{ auth()->user()->created_at->format('d/m/Y') }}</span>
                    </li>
                </ul>

                <a href="{{ route('offres.index') }}" class="btn btn-primary mt-4 w-100">
                    <i class="fas fa-calendar-alt me-2"></i> Voir les offres
                </a>
            </div>
        </div>
    </div>
</div>

@endsection