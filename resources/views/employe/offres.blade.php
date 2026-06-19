@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold"><i class="fas fa-calendar-alt text-primary me-2"></i> Offres disponibles</h4>
</div>

@php
    $dejaUneDemandeActive = auth()->user()->demandes()
        ->whereIn('statut', ['en_attente', 'acceptee'])
        ->exists();

    $enListeAttente = \App\Models\ListeAttente::where('user_id', auth()->id())->exists();
@endphp

<div class="row g-4">
    @forelse($offres as $offre)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">

            {{-- Images --}}
            @if($offre->appartement->images->count() > 0)
            <div class="position-relative">
                <img src="{{ asset('storage/' . $offre->appartement->images->first()->image) }}"
                     class="card-img-top" height="180"
                     style="object-fit:cover;">
                <button class="btn btn-light position-absolute bottom-0 start-50 translate-middle-x mb-2"
                        style="border-radius:20px; font-size:13px; padding: 6px 14px; white-space:nowrap;"
                        data-bs-toggle="modal" data-bs-target="#modal{{ $offre->id }}">
                    <i class="fas fa-th me-1"></i> Afficher toutes les photos
                </button>
            </div>

            {{-- Modal galerie --}}
            <div class="modal fade" id="modal{{ $offre->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold">
                                {{ $offre->appartement->nom }} — Photos
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div id="modalCarousel{{ $offre->id }}" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    @foreach($offre->appartement->images as $index => $img)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <img src="{{ asset('storage/' . $img->image) }}"
                                             class="d-block w-100"
                                             style="max-height:500px; object-fit:contain; border-radius:8px; background:#000;">
                                    </div>
                                    @endforeach
                                </div>
                                @if($offre->appartement->images->count() > 1)
                                <button class="carousel-control-prev" type="button"
                                        data-bs-target="#modalCarousel{{ $offre->id }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon"></span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                        data-bs-target="#modalCarousel{{ $offre->id }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon"></span>
                                </button>
                                @endif
                            </div>
                            <div class="d-flex gap-2 mt-3 flex-wrap">
                                @foreach($offre->appartement->images as $index => $img)
                                <img src="{{ asset('storage/' . $img->image) }}"
                                     height="60" width="80"
                                     style="object-fit:cover; border-radius:6px; cursor:pointer;"
                                     onclick="bootstrap.Carousel.getInstance(document.getElementById('modalCarousel{{ $offre->id }}')).to({{ $index }})">
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @elseif($offre->appartement->image)
                <img src="{{ asset('storage/' . $offre->appartement->image) }}"
                     class="card-img-top" height="180"
                     style="object-fit:cover;">
            @else
                <div class="bg-secondary d-flex align-items-center justify-content-center"
                     style="height:180px;">
                    <i class="fas fa-home fa-3x text-white"></i>
                </div>
            @endif

            <div class="card-body">
                <h5 class="fw-bold">{{ $offre->appartement->nom }} — {{ $offre->appartement->numero }} Apts</h5>
                <p class="text-muted mb-2">
                    <i class="fas fa-map-marker-alt text-danger me-1"></i>
                    {{ $offre->appartement->ville }}
                </p>

                <ul class="list-unstyled mb-3">
                    <li>
                        <i class="fas fa-calendar text-primary me-1"></i>
                        {{ \Carbon\Carbon::parse($offre->date_debut)->format('d/m/Y') }}
                        →
                        {{ \Carbon\Carbon::parse($offre->date_fin)->format('d/m/Y') }}
                    </li>
                    <li>
                        <i class="fas fa-users text-success me-1"></i>
                        {{ $offre->nombre_places }} place(s) disponible(s)
                    </li>
                    <li>
                        <i class="fas fa-home text-secondary me-1"></i>
                        Capacité : <strong>{{ $offre->appartement->capacite }} personne(s)</strong>
                    </li>
                    <li>
                        <i class="fas fa-tag text-warning me-1"></i>
                        Prix :
                        @if(auth()->user()->echelle <= 10)
                            <strong>{{ number_format($offre->prix_echelle_inf_10, 2) }} DH</strong>
                        @else
                            <strong>{{ number_format($offre->prix_echelle_sup_11, 2) }} DH</strong>
                        @endif
                    </li>
                    @if($offre->date_limite)
                    <li>
                        <i class="fas fa-hourglass-half text-warning me-1"></i>
                        Date limite :
                        <strong>{{ \Carbon\Carbon::parse($offre->date_limite)->format('d/m/Y') }}</strong>
                    </li>
                    @endif
                </ul>

                {{-- Équipements --}}
                @php
                    $equipements = $offre->appartement->equipements;
                    if (is_string($equipements)) {
                        $equipements = json_decode($equipements, true) ?? [];
                    }
                    $icons = [
                        'wifi'             => ['fas fa-wifi', 'text-primary', 'Wifi'],
                        'cuisine'          => ['fas fa-utensils', 'text-warning', 'Cuisine'],
                        'parking'          => ['fas fa-car', 'text-success', 'Parking'],
                        'tv'               => ['fas fa-tv', 'text-info', 'TV HD'],
                        'animaux'          => ['fas fa-paw', 'text-danger', 'Animaux'],
                        'travail'          => ['fas fa-briefcase', 'text-secondary', 'Espace travail'],
                        'monte_charge'     => ['fas fa-arrow-up', 'text-primary', 'Monte-charge'],
                        'camera'           => ['fas fa-camera', 'text-dark', 'Caméras'],
                        'animaux_interdit' => ['fas fa-ban', 'text-danger', 'Animaux interdits'],
                    ];
                @endphp
                @if(!empty($equipements))
                <div class="mb-3">
                    @foreach($equipements as $eq)
                        @if(isset($icons[$eq]))
                        <span class="badge bg-light text-dark border me-1 mb-1">
                            <i class="{{ $icons[$eq][0] }} {{ $icons[$eq][1] }} me-1"></i>
                            {{ $icons[$eq][2] }}
                        </span>
                        @endif
                    @endforeach
                </div>
                @endif

                {{-- Carte Google Maps --}}
                @if($offre->appartement->latitude && $offre->appartement->longitude)
                <div class="mb-3">
                    <iframe
                        width="100%"
                        height="150"
                        style="border-radius:8px; border:0;"
                        loading="lazy"
                        src="https://maps.google.com/maps?q={{ $offre->appartement->latitude }},{{ $offre->appartement->longitude }}&z=15&output=embed">
                    </iframe>
                </div>
                @endif

                {{-- Bouton demande --}}
                @php
                    $demande = auth()->user()->demandes()
                        ->where('offre_id', $offre->id)
                        ->latest()
                        ->first();

                    $dejaDepose = $demande !== null;

                    $estExpiree = $offre->date_limite
                        ? \Carbon\Carbon::parse($offre->date_limite)->isPast()
                        : false;
                @endphp

                @if($estExpiree && !$dejaDepose)
                    <button class="btn btn-danger w-100" disabled>
                        <i class="fas fa-clock me-2"></i> Date limite dépassée
                    </button>

                @elseif($dejaDepose && in_array($demande->statut, ['en_attent', 'acceptee']))
                    {{-- ✅ Demande active → bouton annuler --}}
                    <form action="{{ route('demandes.annuler', $demande) }}"
                          method="POST"
                          onsubmit="return confirm('Annuler votre demande pour cette offre ?')">
                        @csrf
                        <button class="btn btn-outline-danger w-100">
                            <i class="fas fa-times me-1"></i> Annuler la demande
                        </button>
                    </form>

                @elseif($dejaDepose && $demande->statut === 'reservee')
                    {{-- ✅ Déjà réservé --}}
                    <button class="btn btn-success w-100" disabled>
                        <i class="fas fa-check me-1"></i> Réservé
                    </button>

                @elseif($dejaDepose && $demande->statut === 'annulee')
                    {{-- ✅ Demande annulée → peut re-postuler --}}
                    <form action="{{ route('demandes.store', $offre) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100"
                                onclick="return confirm('Confirmer votre demande ?')">
                            <i class="fas fa-paper-plane me-2"></i> Envoyer une demande
                        </button>
                    </form>

                @elseif($dejaUneDemandeActive || $enListeAttente)
                    <button class="btn btn-warning w-100" disabled>
                        <i class="fas fa-exclamation-triangle me-2"></i> Demande active en cours
                    </button>

                @else
                    <form action="{{ route('demandes.store', $offre) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100"
                                onclick="return confirm('Confirmer votre demande ?')">
                            <i class="fas fa-paper-plane me-2"></i> Envoyer une demande
                        </button>
                    </form>
                @endif

            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card text-center p-5">
            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Aucune offre disponible pour le moment</h5>
            <p class="text-muted">Revenez plus tard ou attendez une notification par email.</p>
        </div>
    </div>
    @endforelse
</div>

<div class="mt-4">
    {{ $offres->links() }}
</div>

@endsection