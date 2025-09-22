<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketController extends Controller
{
    public function downloadPDF($id)
    {
        $reservation = Reservation::with('event')->findOrFail($id);

        // Générer le QR code en SVG encodé en base64 (aucune dépendance à ImageMagick)
        $qrCode = base64_encode(
            QrCode::format('svg')
                ->size(150)
                ->generate("ID: {$reservation->id} | Client: {$reservation->nom_client}")
        );

        // Charger la vue avec les données
        $pdf = Pdf::loadView('tickets.pdf', [
            'reservation' => $reservation,
            'qrCode' => $qrCode,
        ]);

        return $pdf->download('ticket_reservation_' . $reservation->id . '.pdf');
    }
}
