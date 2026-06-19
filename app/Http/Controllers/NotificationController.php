<?php

namespace App\Http\Controllers;

use App\Models\OffreReservation;
use App\Services\EmailService;

class NotificationController extends Controller
{
    protected EmailService $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function envoyerNouvelleOffre(OffreReservation $offre)
    {
        $this->emailService->notifierNouvelleOffre($offre);

        return redirect()->back()
            ->with('success', 'Notifications envoyées à tous les employés !');
    }
}