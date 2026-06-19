<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nom', 'prenom', 'email', 'password',
        'telephone', 'matricule', 'echelle', 'role'
    ];

    protected $hidden = ['password', 'remember_token'];

    public function demandes()
    {
        return $this->hasMany(DemandeReservation::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function listeAttente()
    {
        return $this->hasMany(ListeAttente::class);
    }

    public function historiques()
    {
        return $this->hasMany(HistoriqueReservation::class);
    }

    public function carteAbonnement()
    {
        return $this->hasOne(CarteAbonnement::class);
    }

    public function isAdmin()
    {
            return $this->role === 'admin';
    }
}
