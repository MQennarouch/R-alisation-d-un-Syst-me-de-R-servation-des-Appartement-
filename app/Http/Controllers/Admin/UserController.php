<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CarteAbonnement;
use App\Notifications\CompteCreéNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'employe')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom'             => 'required|string|max:100',
            'prenom'          => 'required|string|max:100',
            'email'           => 'required|email|unique:users',
            'telephone'       => 'nullable|string|max:20',
            'matricule'       => 'required|string|unique:users',
            'echelle'         => 'required|integer|min:1',
            'code_abonnement' => 'required|string|unique:cartes_abonnements,code_abonnement',
        ]);

        // ✅ Créer l'employé avec le code comme mot de passe
        $user = User::create([
            'nom'       => $request->nom,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'password'  => Hash::make($request->code_abonnement),
            'telephone' => $request->telephone,
            'matricule' => $request->matricule,
            'echelle'   => $request->echelle,
            'role'      => 'employe',
        ]);

                
        // ✅ Créer la carte abonnement
        CarteAbonnement::create([
            'code_abonnement' => $request->code_abonnement,
            'user_id'         => $user->id,
            'statut'          => 'utilise',
        ]);

        // ✅ Envoyer email avec identifiants
        $user->notify(new CompteCreéNotification($request->code_abonnement));

        return redirect()->route('admin.users.index')
                         ->with('success', 'Employé créé et identifiants envoyés par email !');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
                         ->with('success', 'Utilisateur supprimé avec succès !');
    }

    public function show(User $user)
    {
        $reservations = $user->reservations()->with('offre')->latest()->get();
        return view('admin.users.show', compact('user', 'reservations'));
    }
}