<?php

namespace App\Services;

use App\Models\ListeAttente;
use App\Models\Reservation;
use App\Models\HistoriqueReservation;
use App\Models\OffreReservation;

class ListeAttenteService
{
    /**
     * Attribuer la réservation au suivant dans la liste d'attente
     * appelé automatiquement quand un employé annule sa réservation
     */
    public function attribuerSuivant(int $offreId): void
    {
        // Prendre le premier de la liste d'attente
        $suivant = ListeAttente::where('offre_id', $offreId)
            ->orderBy('position')
            ->with('user')
            ->first();

        if (!$suivant) {
            return; // Liste d'attente vide
        }

        $offre = OffreReservation::find($offreId);

        // Calculer le prix selon l'échelle
        $prix = $suivant->user->echelle <= 10
            ? $offre->prix_echelle_inf_10
            : $offre->prix_echelle_sup_11;

        // Créer la réservation
        Reservation::create([
            'user_id'  => $suivant->user_id,
            'offre_id' => $offreId,
            'prix'     => $prix,
            'statut'   => 'validee',
        ]);

        // Sauvegarder dans l'historique
        HistoriqueReservation::create([
            'user_id'        => $suivant->user_id,
            'appartement_id' => $offre->appartement_id,
            'date_debut'     => $offre->date_debut,
            'date_fin'       => $offre->date_fin,
            'statut'         => 'validee',
        ]);

        // Supprimer de la liste d'attente
        $suivant->delete();

        // Réorganiser les positions
        $this->reorganiserPositions($offreId);
    }

    /**
     * Réorganiser les positions après une attribution
     */
    private function reorganiserPositions(int $offreId): void
    {
        $liste = ListeAttente::where('offre_id', $offreId)
            ->orderBy('position')
            ->get();

        foreach ($liste as $index => $item) {
            $item->update(['position' => $index + 1]);
        }
    }
}