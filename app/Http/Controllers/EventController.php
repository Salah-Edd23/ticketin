<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use App\Models\Categorie;


class EventController extends Controller
{
    public function index()
    {
        $events = Event::all();
        return view('events.index', compact('events'));
    }

    public function create()
    {
  $categories = Categorie::all();
    return view('events.create', compact('categories'));   
 }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'lieu' => 'required|string|max:255',
            'date' => 'required|date',
            'heure' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'places_disponibles' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
'categorie_id' => 'nullable|exists:categories,id',
            'statut' => 'nullable|string',
            'type_billet' => 'nullable|string',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

$event = Event::create($validated);

        // Création de billets par défaut
        $types = ['standard', 'vip', 'premium'];
        foreach ($types as $type) {
            $event->billets()->create([
                'type_billet' => $type,
                'prix' => $validated['prix'],
                'places_disponibles' => 100,
                'statut' => 'disponible',
            ]);
        }

        return redirect()->route('events.index')->with('success', 'Événement créé avec succès.');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        $categories = Categorie::all();
    return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'lieu' => 'required|string|max:255',
            'date' => 'required|date',
            'heure' => 'nullable|string',
            'prix' => 'required|numeric|min:0',
            'places_disponibles' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'statut' => 'nullable|string',
            'type_billet' => 'nullable|string',
            'categorie_id' => 'nullable|exists:categories,id',


        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Événement mis à jour avec succès.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return redirect()->route('events.index')->with('success', 'Événement supprimé.');
    }
    
}
