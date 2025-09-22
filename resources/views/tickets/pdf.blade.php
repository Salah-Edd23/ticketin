<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Réservation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            color: #333;
            text-align: center;
            padding: 20px;
        }

        .ticket {
            border: 3px dashed #333;
            border-radius: 10px;
            padding: 30px;
            width: 600px;
            margin: auto;
        }

        .ticket h2 {
            margin-bottom: 20px;
        }

        .qr {
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <h2>🎫 Ticket de Réservation</h2>
        <p><strong>Nom :</strong> {{ $reservation->nom_client }}</p>
        <p><strong>Événement :</strong> {{ $reservation->event->titre }}</p>
        <p><strong>Lieu :</strong> {{ $reservation->event->lieu }}</p>
        <p><strong>Date :</strong> {{ $reservation->event->date_event }}</p>

        <div class="qr">
            <img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR Code">
        </div>
    </div>
</body>
</html>
