<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::with('event')->get();

        return view('reservations.index', compact('reservations'));
    }
    public function confirmer(Reservation $reservation)
{
    $reservation->status = 'confirmée';
    $reservation->save();

    return redirect()->route('reservations.index')->with('success', 'Réservation confirmée.');
}
public function print(Reservation $reservation)
{
    $reservation->load('event', 'billet');
    return view('reservations.ticket', compact('reservation'));
}


    public function create()
{
    $events = Event::with('billets')->get();
    return view('reservations.create', compact('events'));
}

    public function store(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nom_client' => 'required|string|max:255',
            'email_client' => 'required|email|max:255',
            'nombre_de_billets' => 'required|integer|min:1',
            'type_billet' => 'required|string|max:100',
            'prix_total' => 'required|numeric|min:0',
            'status' => 'nullable|string|max:50',
        ]);

        Reservation::create($request->all());

        return redirect()->route('reservations.index')->with('success', 'Réservation créée avec succès.');
    }

    public function show(Reservation $reservation)
    {
        $reservation->load('event');
        return view('reservations.show', compact('reservation'));
    }

    public function edit(Reservation $reservation)
    {
        $events = Event::all();
        return view('reservations.edit', compact('reservation', 'events'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'nom_client' => 'required|string|max:255',
            'email_client' => 'required|email|max:255',
            'nombre_de_billets' => 'required|integer|min:1',
            'type_billet' => 'required|string|max:100',
            'prix_total' => 'required|numeric|min:0',
            'status' => 'nullable|string|max:50',
        ]);

        $reservation->update($request->all());

        return redirect()->route('reservations.index')->with('success', 'Réservation mise à jour.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('reservations.index')->with('success', 'Réservation supprimée.');
    }
}
