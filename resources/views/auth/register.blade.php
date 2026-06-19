<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a237e, #283593);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 550px;
        }
        .card-header {
            background: linear-gradient(135deg, #1a237e, #283593);
            border-radius: 16px 16px 0 0 !important;
            padding: 25px;
            text-align: center;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 12px;
        }
        .form-control:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 0.2rem rgba(26,35,126,0.25);
        }
        .btn-primary {
            background: linear-gradient(135deg, #1a237e, #283593);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <i class="fas fa-user-plus fa-2x text-white mb-2"></i>
        <h4 class="text-white fw-bold mb-0">Créer un compte</h4>
        <p class="text-white-50 mb-0 small">Remplissez le formulaire ci-dessous</p>
    </div>

    <div class="card-body p-4">

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="row">
                {{-- Nom --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Nom</label>
                    <input type="text" name="nom"
                           class="form-control @error('nom') is-invalid @enderror"
                           value="{{ old('nom') }}" placeholder="Nom" required>
                    @error('nom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Prénom --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Prénom</label>
                    <input type="text" name="prenom"
                           class="form-control @error('prenom') is-invalid @enderror"
                           value="{{ old('prenom') }}" placeholder="Prénom" required>
                    @error('prenom')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" placeholder="votre@email.com" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                {{-- Matricule --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Matricule</label>
                    <input type="text" name="matricule"
                           class="form-control @error('matricule') is-invalid @enderror"
                           value="{{ old('matricule') }}" placeholder="Matricule" required>
                    @error('matricule')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Échelle --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Échelle</label>
                    <input type="number" name="echelle"
                           class="form-control @error('echelle') is-invalid @enderror"
                           value="{{ old('echelle') }}" placeholder="Ex: 8" min="1" required>
                    @error('echelle')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Téléphone --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Téléphone</label>
                <input type="text" name="telephone"
                       class="form-control @error('telephone') is-invalid @enderror"
                       value="{{ old('telephone') }}" placeholder="06xxxxxxxx">
                @error('telephone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Code abonnement --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="fas fa-key me-1 text-primary"></i> Code d'abonnement
                </label>
                <input type="text" name="code_abonnement"
                       class="form-control @error('code_abonnement') is-invalid @enderror"
                       value="{{ old('code_abonnement') }}" placeholder="Code fourni par la société" required>
                @error('code_abonnement')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                {{-- Mot de passe --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Mot de passe</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Confirmation --}}
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Confirmer</label>
                    <input type="password" name="password_confirmation"
                           class="form-control" placeholder="••••••••" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary w-100 mt-2">
                <i class="fas fa-user-plus me-2"></i> S'inscrire
            </button>
        </form>

        <hr>
        <p class="text-center mb-0">
            Déjà un compte ?
            <a href="{{ route('login') }}" class="text-primary fw-semibold">Se connecter</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>