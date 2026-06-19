@extends('layouts.admin')

@section('title', 'Ajouter un employé')

@section('content')

<div class="card" style="max-width: 700px; margin: auto;">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> Ajouter un employé</h5>
    </div>
    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Prénom</label>
                    <input type="text" name="prenom" class="form-control"
                           value="{{ old('prenom') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Matricule</label>
                    <input type="text" name="matricule" class="form-control"
                           value="{{ old('matricule') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Échelle</label>
                    <input type="number" name="echelle" class="form-control"
                           value="{{ old('echelle') }}" min="1" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Téléphone</label>
                <input type="text" name="telephone" class="form-control"
                       value="{{ old('telephone') }}" placeholder="06xxxxxxxx">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">
                    <i class="fas fa-key text-warning me-1"></i>
                    Mot de passe
                    
                </label>
                <input type="text" name="code_abonnement" class="form-control"
                       value="{{ old('code_abonnement') }}"
                       placeholder="Ex: EMP2026-001" required>
                <small class="text-muted">
                    L'employé recevra ses identifiants par email
                </small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i> Créer l'employé
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
            </div>
        </form>
    </div>
</div>

@endsection