<?php

namespace App\Services;

use App\Models\OffreReservation;
use App\Models\DemandeReservation;
use App\Models\Reservation;
use App\Models\ListeAttente;
use App\Models\HistoriqueReservation;

class ReservationService
{
    protected PrioriteService $prioriteService;

    public function __construct(PrioriteService $prioriteService)
    {
        $this->prioriteService = $prioriteService;
    }

    /**
     * Traiter les demandes d'une offre :
     * 1. Calculer les scores
     * 2. Trier par priorité
     * 3. Attribuer les places
     * 4. Mettre le reste en liste d'attente
     */
    public function traiterDemandes(OffreReservation $offre): void
    {
        // Calculer les scores de priorité
        $this->prioriteService->calculerScoresPourOffre($offre->id);

        // Récupérer les demandes triées par :
        // 1. score_priorite DESC
        // 2. created_at ASC (ancienneté de la demande)
        // 3. RAND() pour les égalités parfaites
        $demandes = DemandeReservation::where('offre_id', $offre->id)
            ->where('statut', 'en_attente')
            ->with('user')
            ->orderByDesc('score_priorite')
            ->orderBy('created_at')
            ->inRandomOrder()
            ->get();

        $placesDisponibles = $offre->nombre_places;
        $position = 1;

        // Vider l'ancienne liste d'attente pour cette offre
        ListeAttente::where('offre_id', $offre->id)->delete();

        foreach ($demandes as $demande) {
            if ($placesDisponibles > 0) {
                // ✅ Attribuer une réservation
                $prix = $demande->user->echelle <= 10
                    ? $offre->prix_echelle_inf_10
                    : $offre->prix_echelle_sup_11;

                Reservation::create([
                    'user_id'  => $demande->user_id,
                    'offre_id' => $offre->id,
                    'prix'     => $prix,
                    'statut'   => 'validee',
                ]);

                // Sauvegarder dans l'historique
                HistoriqueReservation::create([
                    'user_id'        => $demande->user_id,
                    'appartement_id' => $offre->appartement_id,
                    'date_debut'     => $offre->date_debut,
                    'date_fin'       => $offre->date_fin,
                    'statut'         => 'validee',
                ]);

                // Marquer la demande comme acceptée
                $demande->update(['statut' => 'acceptee']);

                $placesDisponibles--;
            } else {
                // ⏳ Mettre en liste d'attente
                ListeAttente::create([
                    'user_id'  => $demande->user_id,
                    'offre_id' => $offre->id,
                    'position' => $position,
                ]);

                $demande->update(['statut' => 'refusee']);
                $position++;
            }
        }
    }
}