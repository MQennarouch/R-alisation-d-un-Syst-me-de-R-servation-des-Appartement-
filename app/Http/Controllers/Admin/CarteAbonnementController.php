<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarteAbonnement;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CarteAbonnementController extends Controller
{
    public function index()
    {
        $cartes = CarteAbonnement::with('user')->latest()->get();
        return view('admin.cartes.index', compact('cartes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|integer|min:1|max:50',
        ]);

        for ($i = 0; $i < $request->nombre; $i++) {
            CarteAbonnement::create([
                'code_abonnement' => strtoupper(Str::random(10)),
                'statut'          => 'disponible',
            ]);
        }

        return redirect()->route('admin.cartes.index')
                         ->with('success', $request->nombre . ' code(s) générés avec succès !');
    }

    public function destroy(CarteAbonnement $carte)
    {
        if ($carte->statut === 'utilise') {
            return redirect()->route('admin.cartes.index')
                             ->with('error', 'Impossible de supprimer un code déjà utilisé !');
        }

        $carte->delete();
        return redirect()->route('admin.cartes.index')
                         ->with('success', 'Code supprimé avec succès !');
    }
}