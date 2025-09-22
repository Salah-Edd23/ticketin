<?php

namespace App\Http\Controllers;

use App\Mail\ClientInscritMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Client;
use Illuminate\Support\Facades\Mail;

class ClientAuthController extends Controller
{
    // ✅ Affiche le formulaire de connexion
    public function showLoginForm(Request $request)
    {
         if ($request->has('event') && $request->has('places')) {
        session([
            'pending_checkout_event_id' => $request->input('event'),
            'pending_checkout_places' => $request->input('places')
        ]);
    }

        return view('clients.auth.login');
    }

    // ✅ Connexion du client (avec redirection Stripe si réservation en cours)
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('client')->attempt($credentials)) {
            $request->session()->regenerate();

            // 🔁 Redirection vers page de réservation avec données en session
            if (session()->has('pending_checkout_event_id')) {
                $eventId = session()->pull('pending_checkout_event_id');
                $places = session()->pull('pending_checkout_places');

                // On stocke le nombre de places et on redirige vers la page de réservation
                // Redirection directe vers Stripe après login
return redirect()->route('paiement.checkout', [
    'id' => $eventId,
    'nombre_places' => $places
]);

            }

            return redirect()->intended(route('client.dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ])->onlyInput('email');
    }

    // ✅ Affiche le formulaire d'inscription
    public function showRegisterForm()
    {
        return view('clients.auth.register');
    }

    // ✅ Enregistrement du client
    public function register(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'cin' => 'required|string|max:10|unique:clients',
            'email' => 'required|email|unique:clients',
            'ville' => 'required|string|max:255',
            'password' => 'required|min:6|confirmed',
        ]);

        $client = Client::create([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'cin' => $request->cin,
            'email' => $request->email,
            'ville' => $request->ville,
            'password' => bcrypt($request->password),
        ]);

        Mail::to($client->email)->send(new ClientInscritMail($client));

        return redirect()->route('client.dashboard')->with('success', 'Inscription réussie !');
    }

    // ✅ Déconnexion du client
    public function logout(Request $request)
    {
        Auth::guard('client')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('clients.accueil');
    }
}
