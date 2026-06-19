<?php

namespace App\Http\Controllers;

use App\Models\OffreReservation;
use App\Models\DemandeReservation;
use App\Models\ListeAttente;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DemandeReservationController extends Controller
{
    protected ReservationService $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    public function store(Request $request, OffreReservation $offre)
    {
        // ✅ Vérifier si la date limite est dépassée
        if ($offre->date_limite && Carbon::parse($offre->date_limite)->isPast()) {
            return back()->with('error', 'La date limite de soumission est dépassée !');
        }

        // ✅ Vérifier si l'employé a une demande active OU est en liste d'attente
        $dejaUneDemandeActive = DemandeReservation::where('user_id', Auth::id())
                                ->whereIn('statut', ['en_attente', 'acceptee'])
                                ->exists();

        $enListeAttente = ListeAttente::where('user_id', Auth::id())
                          ->exists();

        if ($dejaUneDemandeActive || $enListeAttente) {
            return back()->with('error', 'Vous avez déjà une demande active ou êtes en liste d\'attente.');
        }

        // ✅ Vérifier si l'employé a déjà une demande pour cette offre spécifique
        $dejaDepose = DemandeReservation::where('user_id', Auth::id())
                        ->where('offre_id', $offre->id)
                        ->exists();

        if ($dejaDepose) {
            return back()->with('error', 'Vous avez déjà envoyé une demande pour cette offre.');
        }

        // ✅ Enregistrer la demande en attente
        DemandeReservation::create([
            'user_id'  => Auth::id(),
            'offre_id' => $offre->id,
            'statut'   => 'en_attente',
        ]);

        return back()->with('success', 'Votre demande a été envoyée avec succès ! Elle sera traitée par l\'administrateur.');
    }

    // ✅ Annuler une demande
    public function annuler(DemandeReservation $demande)
    {
        if ($demande->user_id !== Auth::id()) {
            abort(403);
        }

        if (!in_array($demande->statut, ['en_attente', 'acceptee'])) {
            return back()->with('error', 'Cette demande ne peut plus être annulée.');
        }

        $demande->update(['statut' => 'annulee']);

        return back()->with('success', 'Votre demande a été annulée.');
    }
}