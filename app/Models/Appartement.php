<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appartement extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'nom', 'ville', 'capacite',
        'description', 'image', 'statut','numero','equipements','latitude', 'longitude',
    ];
    protected $casts=[
        'equipements'=>'array',
    ];

    public function offres()
    {
        return $this->hasMany(OffreReservation::class);
    }

    public function historiques()
    {
        return $this->hasMany(HistoriqueReservation::class);
    }
    public function images()
    {
    return $this->hasMany(AppartementImage::class);
    }
}