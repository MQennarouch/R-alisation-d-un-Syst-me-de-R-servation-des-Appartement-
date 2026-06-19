@extends('layouts.admin')

@section('title', 'Modifier un appartement')

@section('content')

<div class="card" style="max-width: 700px; margin: auto;">
    <div class="card-header bg-warning text-dark">
        <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Modifier : {{ $appartement->nom }}</h5>
    </div>
    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.appartements.update', $appartement) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nom</label>
                    <input type="text" name="nom" class="form-control"
                           value="{{ old('nom', $appartement->nom) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Ville</label>
                    <input type="text" name="ville" class="form-control"
                           value="{{ old('ville', $appartement->ville) }}" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Capacité</label>
                    <input type="number" name="capacite" class="form-control"
                           value="{{ old('capacite', $appartement->capacite) }}" min="1" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Statut</label>
                    <select name="statut" class="form-select">
                        <option value="disponible" {{ $appartement->statut === 'disponible' ? 'selected' : '' }}>
                            Disponible
                        </option>
                        <option value="indisponible" {{ $appartement->statut === 'indisponible' ? 'selected' : '' }}>
                            Indisponible
                        </option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Description</label>
                <textarea name="description" class="form-control" rows="3">{{ old('description', $appartement->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nombre appartements</label>
                <input type="number" name="numero" class="form-control"
                       value="{{ old('numero', $appartement->numero) }}" min="1" required>
            </div>

            {{-- Localisation --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="fas fa-map-marker-alt text-danger me-1"></i> Localisation
                </label>
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <input type="number" name="latitude" class="form-control"
                               value="{{ old('latitude', $appartement->latitude) }}"
                               placeholder="Latitude (ex: 33.5731)" step="any">
                    </div>
                    <div class="col-md-6 mb-2">
                        <input type="number" name="longitude" class="form-control"
                               value="{{ old('longitude', $appartement->longitude) }}"
                               placeholder="Longitude (ex: -7.5898)" step="any">
                    </div>
                </div>
                <small class="text-muted">
                    Trouvez les coordonnées sur
                    <a href="https://maps.google.com" target="_blank">Google Maps</a>
                    → clic droit → "Plus d'infos sur cet endroit"
                </small>
                {{-- Aperçu carte si coordonnées existent --}}
                @if($appartement->latitude && $appartement->longitude)
                <div class="mt-2">
                    <iframe
                        width="100%"
                        height="150"
                        style="border-radius:8px; border:0;"
                        loading="lazy"
                        src="https://maps.google.com/maps?q={{ $appartement->latitude }},{{ $appartement->longitude }}&z=15&output=embed">
                    </iframe>
                </div>
                @endif
            </div>

            {{-- Équipements --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Équipements</label>
                @php
                    $equipements = $appartement->equipements;
                    if (is_string($equipements)) {
                        $equipements = json_decode($equipements, true) ?? [];
                    }
                    if (!is_array($equipements)) {
                        $equipements = [];
                    }
                @endphp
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

            {{-- Images actuelles --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Images actuelles</label>
                <div class="d-flex gap-2 flex-wrap mb-2" id="images-container">
                    @foreach($appartement->images as $img)
                    <div class="position-relative" id="img-{{ $img->id }}">
                        <img src="{{ asset('storage/' . $img->image) }}"
                             height="80" style="border-radius:8px;">
                        <input type="hidden" name="delete_images[]" value="" id="delete-input-{{ $img->id }}">
                        <button type="button"
                                class="btn btn-danger btn-sm position-absolute top-0 end-0"
                                style="padding: 2px 6px;"
                                onclick="supprimerImage({{ $img->id }})">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Ajouter nouvelles images --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">Ajouter des images</label>
                <input type="file" name="images[]" class="form-control"
                       accept="image/*" multiple>
                <small class="text-muted">Vous pouvez sélectionner plusieurs images</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-2"></i> Modifier
                </button>
                <a href="{{ route('admin.appartements.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Retour
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
function supprimerImage(id) {
    if (confirm('Supprimer cette image ?')) {
        document.getElementById('delete-input-' + id).value = id;
        document.getElementById('img-' + id).style.opacity = '0.3';
        document.getElementById('img-' + id).style.pointerEvents = 'none';
    }
}
</script>
@endsection