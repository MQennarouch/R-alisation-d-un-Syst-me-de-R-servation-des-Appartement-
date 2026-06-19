<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\ListeAttente;
use App\Models\DemandeReservation;
use App\Services\ListeAttenteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    protected ListeAttenteService $listeAttenteService;

    public function __construct(ListeAttenteService $listeAttenteService)
    {
        $this->listeAttenteService = $listeAttenteService;
    }

    public function index()
    {
        $reservations = Auth::user()->reservations()
            ->with('offre.appartement')
            ->latest()
            ->paginate(10);

        $listeAttente = ListeAttente::where('user_id', Auth::id())
            ->with('offre.appartement')
            ->orderBy('position')
            ->get();

        return view('employe.reservations', compact('reservations', 'listeAttente'));
    }

    public function adminIndex()
    {
        $reservations = Reservation::with('user', 'offre.appartement')
            ->latest()
            ->paginate(10);

        return view('admin.reservations.index', compact('reservations'));
    }

    public function annuler(Reservation $reservation)
    {
        if ($reservation->user_id !== Auth::id()) {
            abort(403);
        }

        $reservation->update(['statut' => 'annulee']);

        // ✅ Supprimer la demande pour permettre une nouvelle demande
        DemandeReservation::where('user_id', Auth::id())
            ->where('offre_id', $reservation->offre_id)
            ->delete();

        // Prendre le suivant dans la liste d'attente
        $this->listeAttenteService->attribuerSuivant($reservation->offre_id);

        return redirect()->route('mes-reservations.index')
                         ->with('success', 'Réservation annulée avec succès !');
    }

    // ✅ Quitter la liste d'attente
    public function quitterListeAttente(ListeAttente $listeAttente)
    {
        if ($listeAttente->user_id !== Auth::id()) {
            abort(403);
        }

        $offreId  = $listeAttente->offre_id;
        $position = $listeAttente->position;

        // Supprimer l'entrée
        $listeAttente->delete();

        // Supprimer aussi la demande associée pour permettre une nouvelle demande
        DemandeReservation::where('user_id', Auth::id())
            ->where('offre_id', $offreId)
            ->delete();

        // Réajuster les positions des suivants
        ListeAttente::where('offre_id', $offreId)
            ->where('position', '>', $position)
            ->decrement('position');

        return back()->with('success', 'Vous avez quitté la liste d\'attente.');
    }
}