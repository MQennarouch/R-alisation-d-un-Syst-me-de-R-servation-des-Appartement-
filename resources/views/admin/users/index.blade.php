@extends('layouts.admin')

@section('title', 'Employés')

@section('content')

<div class="card">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-users me-2"></i> Liste des Employés</h5>
        <div class="d-flex gap-2 align-items-center">
            <span class="badge bg-light text-dark">{{ $users->total() }} employés</span>
            <a href="{{ route('admin.users.create') }}" class="btn btn-light btn-sm">
                <i class="fas fa-plus me-1"></i> Ajouter un employé
            </a>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nom complet</th>
                    <th>Email</th>
                    <th>Matricule</th>
                    <th>Échelle</th>
                    <th>Téléphone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                 style="width:35px;height:35px;font-size:14px;">
                                {{ strtoupper(substr($user->prenom, 0, 1)) }}
                            </div>
                            <span class="fw-semibold">{{ $user->prenom }} {{ $user->nom }}</span>
                        </div>
                    </td>
                    <td>{{ $user->email }}</td>
                    <td><span class="badge bg-secondary">{{ $user->matricule }}</span></td>
                    <td>
                        @if($user->echelle <= 10)
                            <span class="badge bg-success">Échelle {{ $user->echelle }}</span>
                        @else
                            <span class="badge bg-warning text-dark">Échelle {{ $user->echelle }}</span>
                        @endif
                    </td>
                    <td>{{ $user->telephone ?? '—' }}</td>
                    <td>
                        <a href="{{ route('admin.users.show', $user) }}"
                           class="btn btn-info btn-sm text-white">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('admin.users.destroy', $user) }}"
                              method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cet employé ?')">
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
                        <i class="fas fa-users fa-2x mb-2 d-block"></i>
                        Aucun employé trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
        {{ $users->links() }}
    </div>
</div>

@endsection