<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\BilletController;
use App\Http\Controllers\PaiementController;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/

Route::get('/accueil', [ClientController::class, 'accueil'])->name('clients.accueil');
Route::get('/evenements', [ClientController::class, 'listeEvenements'])->name('clients.evenements');
Route::get('/evenements/categorie/{id}', [ClientController::class, 'filtrerParCategorie'])->name('clients.evenements.categorie');
Route::get('/evenement/{id}', [ClientController::class, 'detailEvenement'])->name('clients.evenement.detail');
Route::get('/contact', [ClientController::class, 'contact'])->name('clients.contact');
Route::get('/reservation', [ClientController::class, 'reservation'])->name('clients.reservation');

/*
|--------------------------------------------------------------------------
| Authentification commune (admin ou client)
|--------------------------------------------------------------------------
*/

// Formulaire de connexion partagé
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Authentification client dédiée
|--------------------------------------------------------------------------
*/

Route::get('/client/register', [ClientAuthController::class, 'showRegisterForm'])->name('client.register');
Route::post('/client/register', [ClientAuthController::class, 'register'])->name('client.register.submit');

Route::middleware('auth:client')->group(function () {
    Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->name('client.dashboard');
    Route::get('/client/profile', [ClientController::class, 'editProfile'])->name('client.profile');
    Route::post('/client/profile', [ClientController::class, 'updateProfile'])->name('client.profile.update');
    Route::get('/client/reservations', [ClientController::class, 'mesReservations'])->name('client.reservations');
});

/*
|--------------------------------------------------------------------------
| Authentification admin dédiée
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

/*
|--------------------------------------------------------------------------
| Gestion Events / Billets / Réservations (admin)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::resource('events', EventController::class);
    Route::resource('billets', BilletController::class);
    Route::resource('reservations', ReservationController::class);
});

Route::get('/profil/modifier', [ClientController::class, 'editProfile'])->name('client.profile.edit');
Route::post('/client/logout', [ClientAuthController::class, 'logout'])->name('client.logout');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->middleware('auth:client')->name('client.dashboard');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');// Client dashboard
Route::get('/client/dashboard', [ClientController::class, 'dashboard'])->middleware('auth:client')->name('client.dashboard');

// Admin redirection
Route::get('/events', [EventController::class, 'index'])->middleware('auth')->name('events.index');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/evenement/{id}', [ClientController::class, 'detailEvenement'])->name('clients.evenement_detail');
Route::get('/reserver/{id}', [ClientController::class, 'reserver'])->name('client.reserver');
Route::post('/reserver/{id}', [ClientController::class, 'reserverPost'])->name('client.reserver.post');
Route::get('/reservations/{id}/pdf', [ClientController::class, 'reservationPdf'])->name('reservations.ticket.pdf');
Route::get('/reservations/{id}/print', [ClientController::class, 'printReservation'])->name('reservations.print');
Route::post('/reservations/{id}/confirmer', [ClientController::class, 'confirmerReservation'])->name('reservations.confirmer');
Route::post('/paiement/checkout/{id}', [PaiementController::class, 'checkout'])->name('paiement.checkout');
Route::get('/paiement/success/{id}', [PaiementController::class, 'success'])->name('paiement.success');
Route::get('/client/login', [ClientAuthController::class, 'showLoginForm'])->name('client.login');
Route::middleware('auth:client')->group(function () {
    Route::get('/mes-reservations', [ClientController::class, 'mesReservations'])->name('client.reservations');
});
Route::get('/client/reservations/{id}/ticket', [App\Http\Controllers\TicketController::class, 'downloadPDF'])
    ->name('reservations.ticket.pdf')
    ->middleware('auth:client');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::get('/accueil', [ClientController::class, 'accueil'])->name('clients.acceuil');
Route::get('/accueil', [ClientController::class, 'accueil'])->name('clients.acceuil');

Route::get('/accueil', [ClientController::class, 'accueil'])->name('clients.accueil');
Route::get('/contact', [\App\Http\Controllers\ClientController::class, 'contact'])->name('clients.contact');
Route::post('/contact', [\App\Http\Controllers\ClientController::class, 'contactSend'])->name('clients.contact.send');


