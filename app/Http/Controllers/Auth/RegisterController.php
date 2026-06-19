<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\CarteAbonnement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nom'             => 'required|string|max:100',
            'prenom'          => 'required|string|max:100',
            'email'           => 'required|email|unique:users',
            'password'        => 'required|min:6|confirmed',
            'telephone'       => 'nullable|string|max:20',
            'matricule'       => 'required|string|unique:users',
            'echelle'         => 'required|integer|min:1',
            'code_abonnement' => 'required|string',
        ]);

        $carte = CarteAbonnement::where('code_abonnement', $request->code_abonnement)
            ->where('statut', 'disponible')
            ->first();

        if (!$carte) {
            return back()->withErrors([
                'code_abonnement' => "Code d'abonnement invalide ou déjà utilisé."
            ]);
        }

        $user = User::create([
            'nom'       => $request->nom,
            'prenom'    => $request->prenom,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'telephone' => $request->telephone,
            'matricule' => $request->matricule,
            'echelle'   => $request->echelle,
            'role'      => 'employe',
        ]);

        $carte->update([
            'user_id' => $user->id,
            'statut'  => 'utilise',
        ]);

        Auth::login($user);

        return redirect()->route('offres.index');
    }
}