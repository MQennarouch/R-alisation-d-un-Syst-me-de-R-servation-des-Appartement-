<?php

namespace App\Services;

use App\Models\User;
use App\Models\OffreReservation;
use App\Notifications\NouvelleOffreNotification;
use Illuminate\Support\Facades\Notification;

class EmailService
{
    /**
     * Envoyer notification à tous les employés
     * lors de la publication d'une nouvelle offre
     */
    public function notifierNouvelleOffre(OffreReservation $offre): void
    {
        $employes = User::where('role', 'employe')->get();
        Notification::send($employes, new NouvelleOffreNotification($offre));
    }
}