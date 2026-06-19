<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(160deg, #0d1b6e 0%, #1a3a8f 50%, #0d6e4e 100%);
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 460px;
        }

        /* Barre logos en haut */
        .logos-bar {
            background: white;
            border-radius: 16px 16px 0 0;
            padding: 18px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3px solid #1a237e;
        }

        .logos-bar img {
            height: 70px;
            object-fit: contain;
        }

        .logos-bar .divider {
            width: 1px;
            height: 60px;
            background: #ddd;
        }

        /* Titre */
        .title-bar {
            background: linear-gradient(135deg, #1a237e, #1565c0);
            padding: 20px 30px;
            text-align: center;
        }

        .title-bar h4 {
            color: white;
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        .title-bar p {
            color: rgba(255,255,255,0.75);
            font-size: 0.85rem;
            margin: 0;
        }

        /* Formulaire */
        .form-card {
            background: white;
            border-radius: 0 0 16px 16px;
            padding: 32px 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #333;
        }

        .form-control {
            border-radius: 8px;
            padding: 11px 14px;
            border: 1.5px solid #ddd;
            font-size: 0.95rem;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: #1a237e;
            box-shadow: 0 0 0 3px rgba(26,35,126,0.12);
        }

        .btn-login {
            background: linear-gradient(135deg, #1a237e, #1565c0);
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            color: white;
            width: 100%;
            transition: opacity 0.2s, transform 0.1s;
        }

        .btn-login:hover {
            opacity: 0.92;
            transform: translateY(-1px);
            color: white;
        }

        .forgot-link {
            color: #1a237e;
            text-decoration: none;
            font-size: 0.85rem;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }

        /* Footer */
        .footer-text {
            text-align: center;
            color: rgba(255,255,255,0.5);
            font-size: 0.78rem;
            margin-top: 18px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">

    {{-- Barre des logos --}}
    <div class="logos-bar">
        <img src="{{ asset('images/logo-association.png') }}" alt="Association">
        <div class="divider"></div>
        <img src="{{ asset('images/logo-ministere.png') }}" alt="Ministère">
    </div>

    {{-- Titre --}}
    <div class="title-bar">
        <h4>Réservation Appartements</h4>
        <p>Connectez-vous à votre compte</p>
    </div>

    {{-- Formulaire --}}
    <div class="form-card">

        @if($errors->any())
            <div class="alert alert-danger py-2 mb-3">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ $errors->first() }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success py-2 mb-3">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-envelope me-1 text-primary"></i> Email
                </label>
                <input type="email"
                       name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}"
                       placeholder="votre@email.com"
                       required autofocus>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    <i class="fas fa-lock me-1 text-primary"></i> Mot de passe
                </label>
                <input type="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="••••••••"
                       required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4 text-end">
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Mot de passe oublié ?
                </a>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt me-2"></i> Se connecter
            </button>
        </form>
    </div>

    <p class="footer-text">
        © {{ date('Y') }} Ministère de l'Industrie et du Commerce 
    </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>