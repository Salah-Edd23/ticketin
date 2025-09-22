<?php

namespace App\Http\Controllers;

use App\Models\Billet;
use App\Models\Event;
use Illuminate\Http\Request;

class BilletController extends Controller
{
    public function index($eventId)
    {
        $event = Event::findOrFail($eventId);
        $billets = $event->billets;

        return view('billets.index', compact('event', 'billets'));
    }

    public function edit(Event $event, Billet $billet)
    {
        // Sécurité : vérifier que le billet appartient bien à l'événement
        if ($billet->event_id !== $event->id) {
            abort(404);
        }

        return view('billets.edit', compact('event', 'billet'));
    }

    public function update(Request $request, Event $event, Billet $billet)
    {
        // Vérifier appartenance billet/événement
        if ($billet->event_id !== $event->id) {
            abort(404);
        }

        $request->validate([
            'type_billet' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'places_disponibles' => 'required|integer|min:0',
            'statut' => 'required|string',
        ]);

        // Assurez-vous que event_id ne change pas
        $data = $request->only('type_billet', 'prix', 'places_disponibles', 'statut');
        $data['event_id'] = $event->id; // Maintenir l'ID de l'événement actuel

        $billet->update($data);

        return redirect()->route('events.edit', $event)->with('success', 'Billet mis à jour avec succès.');
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'type_billet' => 'required|string',
            'prix' => 'required|numeric|min:0',
            'places_disponibles' => 'required|integer|min:0',
        ]);

        // Ajouter l'ID de l'événement aux données validées
        $validated['event_id'] = $event->id;
        
        $billet = new Billet();
        $billet->event_id = $event->id;
        $billet->type_billet = $validated['type_billet'];
        $billet->prix = $validated['prix'];
        $billet->places_disponibles = $validated['places_disponibles'];
        $billet->statut = $request->input('statut', 'actif'); // Valeur par défaut si non fournie
        $billet->save();

        return redirect()->route('events.edit', $event)->with('success', 'Billet ajouté avec succès.');
    }
}