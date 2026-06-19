<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppartementImage extends Model
{
    protected $table = 'appartement_images';

    protected $fillable = ['appartement_id', 'image'];

    public function appartement()
    {
        return $this->belongsTo(Appartement::class);
    }
}