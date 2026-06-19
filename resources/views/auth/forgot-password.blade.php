<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1a237e, #283593);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 420px;
        }
        .card-header {
            background: linear-gradient(135deg, #1a237e, #283593);
            border-radius: 16px 16px 0 0 !important;
            padding: 25px;
            text-align: center;
        }
        .form-control { border-radius: 8px; padding: 12px; }
        .btn-primary {
            background: linear-gradient(135deg, #1a237e, #283593);
            border: none; padding: 12px;
            border-radius: 8px; font-weight: 600;
        }
    </style>
</head>
<body>

<div class="card">
    <div class="card-header">
        <i class="fas fa-key fa-2x text-white mb-2"></i>
        <h4 class="text-white fw-bold mb-0">Mot de passe oublié</h4>
        <p class="text-white-50 mb-0 small">Entrez votre email pour recevoir un lien</p>
    </div>

    <div class="card-body p-4">

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>{{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">
                    <i class="fas fa-envelope me-1 text-primary"></i> Email
                </label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="votre@email.com" required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-paper-plane me-2"></i> Envoyer le lien
            </button>
        </form>

        <hr>
        <p class="text-center mb-0">
            <a href="{{ route('login') }}" class="text-primary fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Retour à la connexion
            </a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>