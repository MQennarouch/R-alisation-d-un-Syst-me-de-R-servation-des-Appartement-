<?php

namespace App\Services;

use App\Models\User;
use App\Models\DemandeReservation;
use App\Models\HistoriqueReservation;
use Carbon\Carbon;

class PrioriteService
{
    /**
     * Calculer le score de priorité d'un employé pour une offre
     * Règles :
     * 1. Pas de réservation dans les 3 dernières années → priorité haute
     * 2. Moins de réservations totales → priorité haute
     * 3. Ancienneté de la demande → plus tôt = priorité haute
     * 4. Tirage aléatoire en cas d'égalité
     */
    public function calculerScore(User $user, DemandeReservation $demande): int
    {
        $score = 0;

        // Règle 1 — Pas de réservation dans les 3 dernières années (+100 points)
        $aReservationRecente = HistoriqueReservation::where('user_id', $user->id)
            ->where('statut', 'validee')
            ->where('date_debut', '>=', Carbon::now()->subYears(3))
            ->exists();

        if (!$aReservationRecente) {
            $score += 100;
        }

        // Règle 2 — Moins de réservations totales = plus de points
        $totalReservations = HistoriqueReservation::where('user_id', $user->id)
            ->where('statut', 'validee')
            ->count();

        // Max 50 points (0 réservations = 50pts, 5+ = 0pts)
        $score += max(0, 50 - ($totalReservations * 10));

        // Règle 3 — Ancienneté de la demande (plus tôt soumise = plus de points)
        // On retourne le score, l'ordre sera géré par created_at dans ReservationService

        // Règle 4 — Tirage aléatoire géré dans ReservationService en cas d'égalité

        return $score;
    }

    /**
     * Calculer et mettre à jour les scores de toutes les demandes d'une offre
     */
    public function calculerScoresPourOffre(int $offreId): void
    {
        $demandes = DemandeReservation::where('offre_id', $offreId)
            ->where('statut', 'en_attente')
            ->with('user')
            ->get();

        foreach ($demandes as $demande) {
            $score = $this->calculerScore($demande->user, $demande);
            $demande->update(['score_priorite' => $score]);
        }
    }
}