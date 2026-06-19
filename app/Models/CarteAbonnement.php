<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarteAbonnement extends Model
{
    
    use HasFactory;
    protected $table = 'cartes_abonnements';
    protected $fillable = [
        'code_abonnement', 'user_id', 'statut'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
