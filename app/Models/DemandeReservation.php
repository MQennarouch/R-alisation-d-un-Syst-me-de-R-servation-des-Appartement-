<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DemandeReservation extends Model
{
    use HasFactory;
    protected $table = 'demandes_reservations';
    protected $fillable = [
        'user_id', 'offre_id', 'score_priorite', 'statut'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function offre()
    {
        return $this->belongsTo(OffreReservation::class, 'offre_id');
    }
}
