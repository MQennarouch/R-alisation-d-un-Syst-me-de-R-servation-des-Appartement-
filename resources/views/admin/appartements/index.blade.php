@extends('layouts.admin')

@section('title', 'Appartements')

@section('content')

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-home me-2"></i> Liste des Appartements</h5>
        <a href="{{ route('admin.appartements.create') }}" class="btn btn-light btn-sm">
            <i class="fas fa-plus me-1"></i> Ajouter
        </a>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Ville</th>
                    <th>Capacité</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appartements as $appartement)
                <tr>
                    <td>{{ $appartement->id }}</td>
                    <td>
                        @if($appartement->images->count() > 0)
                            <img src="{{ asset('storage/' . $appartement->images->first()->image) }}"
                                 width="60" height="50"
                                 style="object-fit:cover; border-radius:8px;">
                        @elseif($appartement->image)
                            <img src="{{ asset('storage/' . $appartement->image) }}"
                                 width="60" height="50"
                                 style="object-fit:cover; border-radius:8px;">
                        @else
                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center"
                                 style="width:60px;height:50px;">
                                <i class="fas fa-home text-white"></i>
                            </div>
                        @endif
                    </td>
                    <td class="fw-semibold">{{ $appartement->nom }} — Apt {{ $appartement->numero }}</td>
                    <td><i class="fas fa-map-marker-alt text-danger me-1"></i>{{ $appartement->ville }}</td>
                    <td><i class="fas fa-users text-primary me-1"></i>{{ $appartement->capacite }}</td>
                    <td>
                        @if($appartement->statut === 'disponible')
                            <span class="badge bg-success">Disponible</span>
                        @else
                            <span class="badge bg-danger">Indisponible</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.appartements.edit', $appartement) }}"
                           class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.appartements.destroy', $appartement) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cet appartement ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        <i class="fas fa-home fa-2x mb-2 d-block"></i>
                        Aucun appartement trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $appartements->links() }}
    </div>
</div>

@endsection