<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CompteCreéNotification extends Notification
{
    protected string $code;

    public function __construct(string $code)
    {
        $this->code = $code;
    }

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Votre compte a été créé')
            ->greeting('Bonjour ' . $notifiable->prenom . ' ' . $notifiable->nom . ',')
            ->line('Votre compte a été créé sur la plateforme de réservation.')
            ->line('**Vos identifiants de connexion :**')
            ->line('**Email :** ' . $notifiable->email)
            ->line('**Mot de passe :** ' . $this->code)
            ->action('Se connecter', url('/login'))
            ->line('Veuillez changer votre mot de passe après votre première connexion.');
    }
}