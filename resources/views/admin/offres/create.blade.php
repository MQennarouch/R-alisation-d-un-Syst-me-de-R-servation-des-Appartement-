@extends('layouts.admin')

@section('title', 'Nouvelle offre')

@section('content')

<div class="card" style="max-width: 700px; margin: auto;">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-calendar-plus me-2"></i> Publier une nouvelle offre</h5>
    </div>
    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.offres.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Appartement</label>
                <select name="appartement_id" class="form-select" required>
                    <option value="">-- Choisir un appartement --</option>
                    @foreach($appartements as $appartement)
                        <option value="{{ $appartement->id }}"
                            {{ old('appartement_id') == $appartement->id ? 'selected' : '' }}>
                            {{ $appartement->nom }} - {{ $appartement->ville }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Date début séjour</label>
                    <input type="date" name="date_debut" class="form-control"
                           value="{{ old('date_debut') }}"
                           min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                           required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Date fin séjour</label>
                    <input type="date" name="date_fin" class="form-control"
                           value="{{ old('date_fin') }}"
                           min="{{ date('Y-m-d', strtotime('+2 day')) }}"
                           required>
                </div>
            </div>

            {{-- ✅ Date limite de soumission --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="fas fa-hourglass-half text-warning me-1"></i>
                    Date limite de soumission des demandes
                </label>
                <input type="date" name="date_limite" class="form-control"
                       value="{{ old('date_limite') }}"
                       min="{{ date('Y-m-d') }}"
                       required>
                <small class="text-muted">
                    Les employés ne pourront plus soumettre de demande après cette date
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre de places</label>
                <input type="number" name="nombre_places" class="form-control"
                       value="{{ old('nombre_places') }}" min="1" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Prix échelle ≤ 10 <span class="text-muted">(DH)</span>
                    </label>
                    <input type="number" name="prix_echelle_inf_10" class="form-control"
                           value="{{ old('prix_echelle_inf_10') }}" min="0" step="0.01" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">
                        Prix échelle ≥ 11 <span class="text-muted">(DH)</span>
                    </label>
                    <input type="number" name="prix_echelle_sup_11" class="form-control"
                           value="{{ old('prix_echelle_sup_11') }}" min="0" step="0.01" required>
                </div>
            </div>

            <div class="d-flex gap-2 mt-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-paper-plane me-2"></i> Publier l'offre
                </button>
                <a href="{{ route('admin.offres.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.querySelector('input[name="date_debut"]').addEventListener('change', function() {
        let dateDebut = new Date(this.value);

        // Date fin min = date_debut + 1 jour
        let minDateFin = new Date(dateDebut);
        minDateFin.setDate(minDateFin.getDate() + 1);
        document.querySelector('input[name="date_fin"]').min = minDateFin.toISOString().split('T')[0];

        // Date limite max = date_debut - 1 jour
        let maxDateLimite = new Date(dateDebut);
        maxDateLimite.setDate(maxDateLimite.getDate() - 1);
        document.querySelector('input[name="date_limite"]').max = maxDateLimite.toISOString().split('T')[0];
    });
</script>
@endsection