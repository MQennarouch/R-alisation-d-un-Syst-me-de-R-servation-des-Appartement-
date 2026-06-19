<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appartement;
use App\Models\OffreReservation;
use App\Models\Reservation;
use App\Models\DemandeReservation;
use App\Models\ListeAttente;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            // Employés
            'total_users' => User::where('role', 'employe')->count(),

            // Appartements
            'total_appartements' => Appartement::count(),

            // Offres
            'offres_ouvertes' => OffreReservation::where('statut', 'ouverte')->count(),

            // Réservations
            'reservations_validees' => Reservation::where('statut', 'validee')->count(),

            // Demandes en attente
            'demandes_en_attente' => DemandeReservation::where('statut', 'en_attente')->count(),

            // Liste d’attente
            'liste_attente' => ListeAttente::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
