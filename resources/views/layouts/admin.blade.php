<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration — @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --sidebar-hover: rgba(255,255,255,0.08);
            --sidebar-active: #1d4ed8;
            --sidebar-width: 260px;
            --topbar-h: 64px;
        }

        * { box-sizing: border-box; }

        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            z-index: 200;
            overflow-y: auto;
        }

        .sidebar-brand {
            padding: 24px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-brand .brand-icon {
            width: 40px; height: 40px;
            background: #1d4ed8;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: white;
            flex-shrink: 0;
        }

        .sidebar-brand .brand-text {
            color: white;
            font-size: 0.85rem;
            font-weight: 700;
            line-height: 1.3;
        }

        .sidebar-brand .brand-text span {
            display: block;
            color: rgba(255,255,255,0.45);
            font-weight: 400;
            font-size: 0.75rem;
        }

        .sidebar-section {
            padding: 20px 12px 8px;
            font-size: 0.68rem;
            font-weight: 700;
            color: rgba(255,255,255,0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 10px 14px;
            margin: 2px 8px;
            border-radius: 8px;
            color: rgba(255,255,255,0.65);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-link-item i {
            width: 18px;
            text-align: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .nav-link-item:hover {
            background: var(--sidebar-hover);
            color: white;
        }

        .nav-link-item.active {
            background: var(--sidebar-active);
            color: white;
            font-weight: 600;
        }

        .sidebar-footer {
            margin-top: auto;
            padding: 16px 12px;
            border-top: 1px solid rgba(255,255,255,0.08);
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 14px;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.15);
            background: transparent;
            color: rgba(255,255,255,0.6);
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: rgba(239,68,68,0.15);
            border-color: rgba(239,68,68,0.4);
            color: #f87171;
        }

        /* ── TOPBAR ── */
        .topbar {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--topbar-h);
            background: white;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            z-index: 100;
        }

        .topbar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #0f172a;
        }

        .topbar-user {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-avatar {
            width: 36px; height: 36px;
            background: #1d4ed8;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .user-name {
            font-size: 0.875rem;
            font-weight: 600;
            color: #0f172a;
        }

        .user-role {
            font-size: 0.75rem;
            color: #64748b;
        }

        /* ── MAIN ── */
        .main-content {
            margin-left: var(--sidebar-width);
            padding-top: calc(var(--topbar-h) + 24px);
            padding-left: 28px;
            padding-right: 28px;
            padding-bottom: 28px;
            min-height: 100vh;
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
            border-bottom: 2px solid #e2e8f0;
        }

        .btn { border-radius: 7px; font-size: 0.875rem; }
    </style>
</head>
<body>

{{-- SIDEBAR --}}
<aside class="sidebar">
    <div class="sidebar-brand">
         
         <div style="width:1px; height:36px; background:rgba(255,255,255,0.2);"></div>
         <img src="/images/logo-ministere.png" alt="Ministère"
         style="height:38px; object-fit:contain; filter:brightness(0) invert(1);">
    </div>

    <div class="sidebar-section">Menu principal</div>

    <nav>
        <a href="{{ route('admin.dashboard') }}"
           class="nav-link-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <a href="{{ route('admin.appartements.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.appartements.*') ? 'active' : '' }}">
            <i class="fas fa-home"></i> Appartements
        </a>
        <a href="{{ route('admin.offres.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.offres.*') ? 'active' : '' }}">
            <i class="fas fa-calendar-alt"></i> Offres
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="fas fa-users"></i> Employés
        </a>

        <div class="sidebar-section">Gestion</div>

        <a href="{{ route('admin.reservations.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
            <i class="fas fa-book"></i> Réservations
        </a>
        <a href="{{ route('admin.liste-attente.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.liste-attente.*') ? 'active' : '' }}">
            <i class="fas fa-clock"></i> Liste d'attente
        </a>
        <a href="{{ route('admin.statistiques.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.statistiques.*') ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Statistiques
        </a>
        <a href="{{ route('admin.cartes.index') }}"
           class="nav-link-item {{ request()->routeIs('admin.cartes.*') ? 'active' : '' }}">
            <i class="fas fa-key"></i> Codes abonnement
        </a>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>

{{-- TOPBAR --}}
<div class="topbar">
    <div class="topbar-title">@yield('title', 'Dashboard')</div>
    <div class="topbar-user">
        <div class="user-avatar">
            {{ strtoupper(substr(auth()->user()->prenom, 0, 1)) }}{{ strtoupper(substr(auth()->user()->nom, 0, 1)) }}
        </div>
        <div>
            <div class="user-name">{{ auth()->user()->prenom }} {{ auth()->user()->nom }}</div>
            <div class="user-role">Administrateur</div>
        </div>
    </div>
</div>

{{-- MAIN --}}
<main class="main-content">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>