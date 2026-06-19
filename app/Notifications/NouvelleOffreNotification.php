<?php

namespace App\Notifications;

use App\Models\OffreReservation;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NouvelleOffreNotification extends Notification
{
    protected OffreReservation $offre; // ✅ type ajouté

    public function __construct(OffreReservation $offre)
    {
        $this->offre = $offre;
    }

    public function via(object $notifiable): array // ✅ type ajouté
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage // ✅ type ajouté
    {
        $dateDebut = \Carbon\Carbon::parse($this->offre->date_debut)->format('d/m/Y'); // ✅ Carbon::parse
        $dateFin   = \Carbon\Carbon::parse($this->offre->date_fin)->format('d/m/Y');   // ✅ Carbon::parse

        return (new MailMessage)
            ->subject('Nouvelle offre de réservation disponible !')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Une nouvelle offre de réservation vient d\'être publiée.')
            ->line('**Appartement :** ' . $this->offre->appartement->nom)
            ->line('**Ville :** ' . $this->offre->appartement->ville)
            ->line('**Période :** du ' . $dateDebut . ' au ' . $dateFin)
            ->line('**Places disponibles :** ' . $this->offre->nombre_places)
            ->action('Voir l\'offre', url('/offres'))
            ->line('Dépêchez-vous, les places sont limitées !');
    }
}
