<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Event;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketMail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PaiementController extends Controller
{
    public function __construct()
    {
        // Middleware retiré volontairement pour gestion manuelle
    }

    public function checkout($id, Request $request)
    {
        if (!Auth::guard('client')->check()) {
            session([
                'pending_checkout_event_id' => $id,
                'pending_checkout_places' => $request->input('nombre_places')
            ]);
            return redirect()->route('client.login', [
                'event' => $id,
                'places' => $request->input('nombre_places')
            ]);
        }

        $evenement = Event::findOrFail($id);
        $nombrePlaces = $request->input('nombre_places') ?? session('pending_checkout_places') ?? 1;

        session()->forget('pending_checkout_places');
        session()->forget('pending_checkout_event_id');

        $prixTotal = $evenement->prix * $nombrePlaces;

        Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

        $checkout_session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'eur',
                    'product_data' => [
                        'name' => $evenement->titre,
                    ],
                    'unit_amount' => $prixTotal * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('paiement.success', [
                'id' => $evenement->id,
                'nombre_places' => $nombrePlaces,
            ]),
            'cancel_url' => route('client.reserver', $evenement->id),
        ]);

        return redirect($checkout_session->url);
    }

    public function success($id, Request $request)
    {
        $evenement = Event::findOrFail($id);
        $user = Auth::guard('client')->user();

        $reservation = Reservation::create([
            'client_id'         => $user->id,
            'event_id'          => $evenement->id,
            'nom_client'        => $user->nom,
            'email_client'      => $user->email,
            'nombre_de_billets' => $request->nombre_places,
            'type_billet'       => 'Standard',
            'prix_total'        => $evenement->prix * $request->nombre_places,
            'status'            => 'payé',
            'date_reservation'  => now(),
        ]);

        // ✅ Générer le QR Code
        $qrCode = base64_encode(
            QrCode::format('svg')
                ->size(150)
                ->generate("ID: {$reservation->id} | Client: {$reservation->nom_client}")
        );

        // ✅ Générer le PDF avec le QR Code
        $pdf = Pdf::loadView('tickets.pdf', [
            'reservation' => $reservation,
            'qrCode' => $qrCode
        ]);

        // ✅ Enregistrer temporairement
        $pdfPath = storage_path('app/public/ticket_' . $reservation->id . '.pdf');
        $pdf->save($pdfPath);

        // ✅ Envoi email avec pièce jointe
        Mail::to($user->email)->send(new TicketMail($reservation, $pdfPath));

        // ✅ Supprimer fichier PDF temporaire
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
        }

        return view('clients.paiement_success', compact('evenement'));
    }
}
