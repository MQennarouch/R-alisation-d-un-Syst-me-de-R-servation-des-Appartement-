<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OffreReservation;
use App\Models\Appartement;
use App\Models\User;
use App\Models\Reservation;
use App\Models\ListeAttente;
use App\Models\DemandeReservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NouvelleOffreNotification;

class OffreReservationController extends Controller
{
    protected ReservationService $reservationService;

    public function __construct(ReservationService $reservationService)
    {
        $this->reservationService = $reservationService;
    }

    public function index()
    {
        $offres = OffreReservation::with('appartement')->latest()->paginate(10);
        return view('admin.offres.index', compact('offres'));
    }

    public function indexEmploye()
    {
        $offres = OffreReservation::with(['appartement.images', 'appartement'])
                    ->where('statut', 'ouverte')
                    ->latest()
                    ->paginate(10);
        return view('employe.offres', compact('offres'));
    }

    public function create()
    {
        $appartements = Appartement::where('statut', 'disponible')->get();
        return view('admin.offres.create', compact('appartements'));
    }

    public function traiter(OffreReservation $offre)
    {
        $this->reservationService->traiterDemandes($offre);

        return redirect()->route('admin.offres.details', $offre)
                         ->with('success', 'Demandes traitées avec succès !');
    }

    public function details(OffreReservation $offre)
    {
        $offre->load('appartement');

        $reservations = Reservation::with('user')
            ->where('offre_id', $offre->id)
            ->get();

        $listeAttente = ListeAttente::with('user')
            ->where('offre_id', $offre->id)
            ->orderBy('position')
            ->get();

        $demandes = DemandeReservation::with('user')
            ->where('offre_id', $offre->id)
            ->orderByDesc('score_priorite')
            ->get();

        return view('admin.offres.details', compact('offre', 'reservations', 'listeAttente', 'demandes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'appartement_id'      => 'required|exists:appartements,id',
            'date_debut'          => 'required|date|after:today',
            'date_fin'            => 'required|date|after:date_debut',
            'date_limite'         => 'nullable|date|before:date_debut',
            'prix_echelle_inf_10' => 'required|numeric|min:0',
            'prix_echelle_sup_11' => 'required|numeric|min:0',
            'nombre_places'       => 'required|integer|min:1',
        ]);

        $offre = OffreReservation::create([
            'appartement_id'      => $request->appartement_id,
            'date_debut'          => $request->date_debut,
            'date_fin'            => $request->date_fin,
            'date_limite'         => $request->date_limite,
            'prix_echelle_inf_10' => $request->prix_echelle_inf_10,
            'prix_echelle_sup_11' => $request->prix_echelle_sup_11,
            'nombre_places'       => $request->nombre_places,
            'statut'              => 'ouverte',
        ]);

        $employes = User::where('role', 'employe')->get();
        Notification::send($employes, new NouvelleOffreNotification($offre));

        return redirect()->route('admin.offres.index')
                         ->with('success', 'Offre publiée et employés notifiés !');
    }

    public function destroy(OffreReservation $offre)
    {
        $offre->delete();
        return redirect()->route('admin.offres.index')
                         ->with('success', 'Offre supprimée avec succès !');
    }
}