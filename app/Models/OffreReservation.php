<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class OffreReservation extends Model
{
     use HasFactory;
     
     protected $table = 'offres_reservations';
    protected $fillable = [
        'appartement_id', 'date_debut', 'date_fin',
        'date_limite',
        'prix_echelle_inf_10', 'prix_echelle_sup_11',
        'nombre_places', 'statut'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
        'date_limite'  => 'date',
    ];

    public function appartement()
    {
        return $this->belongsTo(Appartement::class);
    }

    public function demandes()
    {
        return $this->hasMany(DemandeReservation::class, 'offre_id');
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'offre_id');
    }

    public function listeAttente()
    {
        return $this->hasMany(ListeAttente::class, 'offre_id');
    }

    // Prix selon l'échelle de l'employé
    public function prixPourUser(User $user)
    {
        return $user->echelle <= 10
            ? $this->prix_echelle_inf_10
            : $this->prix_echelle_sup_11;
    }
}
