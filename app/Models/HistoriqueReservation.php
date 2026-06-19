<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoriqueReservation extends Model
{
    use HasFactory;
    protected $table = 'historiques_reservations';
    protected $fillable = [
        'user_id', 'appartement_id',
        'date_debut', 'date_fin', 'statut'
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appartement()
    {
        return $this->belongsTo(Appartement::class);
    }
}
