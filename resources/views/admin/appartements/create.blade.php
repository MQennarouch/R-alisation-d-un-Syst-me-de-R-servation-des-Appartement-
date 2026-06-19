@extends('layouts.admin')

@section('title', 'Ajouter un appartement')

@section('content')

<div class="card" style="max-width: 700px; margin: auto;">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-plus me-2"></i> Ajouter un appartement</h5>
    </div>
    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.appartements.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Ville</label>
                    <input type="text" name="ville" class="form-control"
                           value="{{ old('ville') }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Capacité</label>
                    <input type="number" name="capacite" class="form-control"
                           value="{{ old('capacite') }}" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="disponible">Disponible</option>
                        <option value="indisponible">Indisponible</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre appartements</label>
                <input type="number" name="numero" class="form-control"
                       value="{{ old('numero', 1) }}" min="1" required>
            </div>

            {{-- Localisation --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="fas fa-map-marker-alt text-danger me-1"></i> Localisation
                </label>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <input type="texte" name="latitude" class="form-control"
                               value="{{ old('latitude') }}"
                               placeholder="Latitude (ex: 33.5731)" >
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="texte" name="longitude" class="form-control"
                               value="{{ old('longitude') }}"
                               placeholder="Longitude (ex: -7.5898)" >
                    </div>
                </div>
                <small class="text-muted">
                    Trouvez les coordonnées sur
                    <a href="https://maps.google.com" target="_blank">Google Maps</a>
                    → clic droit → "Plus d'infos sur cet endroit"
                </small>
            </div>

            {{-- Équipements --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Équipements</label>
                @php $equipements = old('equipements', []); @endphp
                <div class="row border rounded p-3">
                    <div class="col-md-6">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="wifi" id="wifi"
                                {{ in_array('wifi', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="wifi">
                                <i class="fas fa-wifi text-primary me-1"></i> Wifi
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="cuisine" id="cuisine"
                                {{ in_array('cuisine', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="cuisine">
                                <i class="fas fa-utensils text-warning me-1"></i> Cuisine
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="parking" id="parking"
                                {{ in_array('parking', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="parking">
                                <i class="fas fa-car text-success me-1"></i> Parking
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="tv" id="tv"
                                {{ in_array('tv', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="tv">
                                <i class="fas fa-tv text-info me-1"></i> TV HD
                            </label>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="animaux" id="animaux"
                                {{ in_array('animaux', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="animaux">
                                <i class="fas fa-paw text-danger me-1"></i> Animaux acceptés
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="animaux_interdit" id="animaux_interdit"
                                {{ in_array('animaux_interdit', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="animaux_interdit">
                                <i class="fas fa-ban text-danger me-1"></i> Animaux interdits
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="travail" id="travail"
                                {{ in_array('travail', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="travail">
                                <i class="fas fa-briefcase text-secondary me-1"></i> Espace de travail
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="monte_charge" id="monte_charge"
                                {{ in_array('monte_charge', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="monte_charge">
                                <i class="fas fa-arrow-up text-primary me-1"></i> Monte-charge
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" name="equipements[]" value="camera" id="camera"
                                {{ in_array('camera', $equipements) ? 'checked' : '' }}>
                            <label class="form-check-label" for="camera">
                                <i class="fas fa-camera text-dark me-1"></i> Caméras surveillance
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Images</label>
                <input type="file" name="images[]" class="form-control" accept="image/*" multiple>
                <small class="text-muted">Vous pouvez sélectionner plusieurs images</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i> Enregistrer
                </button>
                <a href="{{ route('admin.appartements.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
            </div>
        </form>
    </div>
</div>

@endsection