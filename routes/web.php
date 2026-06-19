<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AppartementController;
use App\Http\Controllers\Admin\OffreReservationController as AdminOffreController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\StatistiqueController;
use App\Http\Controllers\Admin\ListeAttenteController;
use App\Http\Controllers\Admin\CarteAbonnementController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\DemandeReservationController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return redirect()->route('login');
});

// AUTH
Route::middleware('guest')->group(function () {
    Route::get('/login',    [LoginController::class, 'showForm'])->name('login');
    Route::post('/login',   [LoginController::class, 'login']);
    //Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    //Route::post('/register',[RegisterController::class, 'register']);
    Route::get('/forgot-password',  [ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendLink'])->name('password.email');

    Route::get('/reset-password/{token}', function (string $token) {
        return view('auth.reset-password', ['token' => $token]);
    })->name('password.reset');

    Route::post('/reset-password', function (Request $request) {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password'       => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Mot de passe réinitialisé avec succès !')
            : back()->withErrors(['email' => __($status)]);
    })->name('password.update');
});

// LOGOUT
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ADMIN
// ADMIN
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('appartements', AppartementController::class);
        Route::resource('offres', AdminOffreController::class);
        Route::resource('users', UserController::class);
        Route::resource('cartes', CarteAbonnementController::class);
        Route::get('/reservations', [ReservationController::class, 'adminIndex'])->name('reservations.index');
        Route::get('/statistiques', [StatistiqueController::class, 'index'])->name('statistiques.index');
        Route::get('/liste-attente', [ListeAttenteController::class, 'index'])->name('liste-attente.index');
        Route::post('/notifications/offre/{offre}', [NotificationController::class, 'envoyerNouvelleOffre'])->name('notifications.offre');
        Route::post('/offres/{offre}/traiter', [AdminOffreController::class, 'traiter'])->name('offres.traiter');
        Route::get('/offres/{offre}/details', [AdminOffreController::class, 'details'])->name('offres.details');
    
        



        // ✅ Route image — après le resource
        Route::delete('/images/{image}', function(\App\Models\AppartementImage $image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image);
            $image->delete();
            return back()->with('success', 'Image supprimée !');
        })->name('appartements.images.destroy');
    });

// EMPLOYÉ
Route::middleware('auth')->group(function () {
    Route::get('/offres', [AdminOffreController::class, 'indexEmploye'])->name('offres.index');
    Route::post('/demandes/{offre}', [DemandeReservationController::class, 'store'])->name('demandes.store');
    Route::get('/mes-reservations', [ReservationController::class, 'index'])->name('mes-reservations.index');
    Route::post('/reservations/{reservation}/annuler', [ReservationController::class, 'annuler'])->name('reservations.annuler');
    Route::get('/profil', function () {
        return view('employe.profil');
    })->name('profil');
    Route::post('/demandes/{demande}/annuler', [DemandeReservationController::class, 'annuler'])->name('demandes.annuler');
    Route::post('/liste-attente/{listeAttente}/annuler', [ReservationController::class, 'quitterListeAttente'])->name('liste-attente.annuler');


});