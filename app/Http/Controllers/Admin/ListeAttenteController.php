<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ListeAttente;

class ListeAttenteController extends Controller
{
    public function index()
    {
        $liste = ListeAttente::with('user', 'offre.appartement')
            ->orderBy('offre_id')
            ->orderBy('position')
            ->paginate(10);

        return view('admin.liste_attente', compact('liste'));
    }
}