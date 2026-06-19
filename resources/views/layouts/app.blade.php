<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation Appartements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root { --nav-h: 72px; }

        body {
            background: #f8fafc;
            font-family: 'Segoe UI', sans-serif;
            padding-top: var(--nav-h);
        }

        /* ── NAVBAR ── */
        .navbar {
            height: var(--nav-h);
            background: white !important;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 6px rgba(0,0,0,0.05);
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 100;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #0f172a !important;
            font-weight: 700;
            font-size: 1rem;
        }

        .brand-icon {
            width: 34px; height: 34px;
            background: #1d4ed8;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 15px;
        }

        .nav-item .nav-link {
            color: #64748b !important;
            font-size: 0.875rem;
            font-weight: 500;
            padding: 6px 12px !important;
            border-radius: 7px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .nav-item .nav-link:hover {
            background: #f1f5f9;
            color: #0f172a !important;
        }

        .nav-item .nav-link.active-link {
            background: #eff6ff;
            color: #1d4ed8 !important;
            font-weight: 600;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 5px 12px 5px 6px;
            border-radius: 30px;
            background: #f1f5f9;
            font-size: 0.85rem;
            font-weight: 600;
            color: #0f172a;
            text-decoration: none;
        }

        .user-pill:hover { background: #e2e8f0; }

        .user-pill .avatar {
            width: 28px; height: 28px;
            background: #1d4ed8;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 0.72rem;
            font-weight: 700;
        }

        .btn-deconnexion {
            background: transparent;
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            font-size: 0.82rem;
            padding: 5px 14px;
            border-radius: 7px;
            font-weight: 500;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-deconnexion:hover {
            background: #fee2e2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        /* ── CONTENT ── */
        .page-content {
            padding: 28px 0;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
        }

        .card-header {
            border-radius: 12px 12px 0 0 !important;
            border-bottom: 1px solid #f1f5f9;
        }

        .table th {
            background: #f8fafc;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
        }

        .btn { border-radius: 7px; font-size: 0.875rem; }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('offres.index') }}">
             <img src="/images/logo-association.png" alt="Association"
                 style="height:50px; object-fit:contain;">
            <div style="width:1px; height:44px; background:#e2e8f0; margin:0 10px;"></div>
            <img src="/images/logo-ministere.png" alt="Ministère"
              style="height:50px; width:160px; object-fit:contain;">
            
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav mx-auto gap-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('offres.index') ? 'active-link' : '' }}"
                       href="{{ route('offres.index') }}">
                        <i class="fas fa-calendar-alt"></i> Offres
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('mes-reservations.index') ? 'active-link' : '' }}"
                       href="{{ route('mes-reservations.index') }}">
                        <i class="fas fa-book"></i> Mes Réservations
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('profil') }}" class="user-pill">
                    <div class="avatar">
                        {{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}{{ strtoupper(substr(auth()->user()->nom, 0, 1)) }}
                    </div>
                    {{ auth()->user()->prenom }} {{ auth()->user()->nom }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-deconnexion">
                        <i class="fas fa-sign-out-alt me-1"></i> Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

{{-- CONTENU --}}
<div class="container page-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>