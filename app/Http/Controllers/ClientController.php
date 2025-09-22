<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Categorie;
use App\Models\Client;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ClientController extends Controller
{
    // 🏠 Page d'accueil
    public function accueil()
    {
        $slides = Event::whereNotNull('image')->latest()->take(10)->get();
        return view('clients.accueil', compact('slides'));
    }

    // 📅 Tous les événements
    public function listeEvenements()
    {
        $evenements = Event::with('categorie')->latest()->get();
        $categories = Categorie::all();

        return view('clients.evenements', compact('evenements', 'categories'));
    }

    // 🎯 Événements par catégorie (ancienne méthode conservée)
    public function filtrerParCategorie($id)
    {
        $categories = Categorie::all();
        $evenements = Event::where('categorie_id', $id)->latest()->get();

        return view('clients.evenements', compact('evenements', 'categories'));
    }

    // 🎯 Version avec nom de catégorie
    public function evenementsParCategorie($id)
    {
        $evenements = Event::with('categorie')->where('categorie_id', $id)->latest()->get();
        $categories = Categorie::all();
        $categorie = Categorie::findOrFail($id);

        return view('clients.evenements', compact('evenements', 'categories', 'categorie'));
    }

    // 👤 Affiche le formulaire de modification du profil client
    public function editProfile()
    {
        $client = Auth::guard('client')->user();

        if (!$client) {
            return redirect()->route('clients.login')->with('error', 'Veuillez vous connecter.');
        }

        return view('clients.profile', compact('client'));
    }

    // 💾 Mise à jour des infos client
    public function updateProfile(Request $request)
    {
        $client = Auth::guard('client')->user();

        if (!$client) {
            return redirect()->route('clients.login')->with('error', 'Non autorisé.');
        }

        $request->validate([
            'nom' => 'required',
            'prenom' => 'required',
            'cin' => 'required',
            'ville' => 'required',
            'email' => 'required|email|unique:clients,email,' . $client->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $client->update([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'cin' => $request->cin,
            'ville' => $request->ville,
            'email' => $request->email,
            'password' => $request->password ? Hash::make($request->password) : $client->password,
        ]);

        return back()->with('success', 'Profil mis à jour avec succès.');
    }

    // 🧑‍💻 Espace personnel
    public function dashboard()
    {
        $client = Auth::guard('client')->user();

        if (!$client) {
            return redirect()->route('clients.login')->with('error', 'Veuillez vous connecter.');
        }

        return view('clients.dashboard', compact('client'));
    }
   public function detailEvenement($id)
{
    $evenement = Event::findOrFail($id);
    return view('clients.evenement_detail', compact('evenement'));
}
public function reserverPost(Request $request, $id)
{
    $request->validate([
        'nom' => 'required|string|max:255',
        'prenom' => 'required|string|max:255',
        'email' => 'required|email',
        'quantite' => 'required|integer|min:1|max:10',
    ]);

    Reservation::create([
        'evenement_id' => $id,
        'client_id' => Auth::id(),
        'nom' => $request->nom,
        'prenom' => $request->prenom,
        'email' => $request->email,
        'quantite' => $request->quantite,
        'status' => 'confirmé',
    ]);

    return redirect()->route('client.reservations')->with('success', 'Votre réservation a bien été enregistrée.');
}
public function reserver($id)
{
    $evenement = Event::findOrFail($id);
    return view('clients.reserver', compact('evenement'));
}
public function mesReservations()
{
    $client = Auth::guard('client')->user();

    $reservations = $client->reservations()->with('event')->latest()->get();

    return view('clients.mes-reservations', compact('reservations'));
}
// Dans app/Http/Controllers/ClientController.php

public function contact()
{
    return view('clients.contact');
}

public function contactSend(Request $request)
{
    $validated = $request->validate([
        'nom' => 'required|string|max:60',
        'email' => 'required|email|max:100',
        'sujet' => 'required|string|max:120',
        'message' => 'required|string|max:2000',
    ]);

    // Ex: Mail ou BDD (ici simple message de succès)
    // Mail::to('admin@tonsite.com')->send(new \App\Mail\ContactMail($validated));

    return back()->with('success', 'Votre message a bien été envoyé. Nous vous répondrons au plus vite !');
}


}
