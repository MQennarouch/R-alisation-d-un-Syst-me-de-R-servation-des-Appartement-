<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appartement;
use App\Models\Reservation;
use App\Models\DemandeReservation;
use App\Models\OffreReservation;

class StatistiqueController extends Controller
{
    public function index()
    {
        $stats = [
            'total_employes'        => User::where('role', 'employe')->count(),
            'total_appartements'    => Appartement::count(),
            'total_reservations'    => Reservation::where('statut', 'validee')->count(),
            'total_annulations'     => Reservation::where('statut', 'annulee')->count(),
            'demandes_en_attente'   => DemandeReservation::where('statut', 'en_attente')->count(),
            'offres_ouvertes'       => OffreReservation::where('statut', 'ouverte')->count(),

            // Réservations par mois
            'reservations_par_mois' => Reservation::selectRaw('MONTH(created_at) as mois, COUNT(*) as total')
                ->where('statut', 'validee')
                ->groupBy('mois')
                ->orderBy('mois')
                ->get(),
        ];

        return view('admin.statistiques', compact('stats'));
    }
}