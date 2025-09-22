<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>🎫 Ticket - {{ $reservation->evenement->titre }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 30px;
            background-color: #f3f4f6;
            color: #111827;
        }

        .ticket {
            max-width: 700px;
            border: 3px dashed #6b7280;
            border-radius: 12px;
            padding: 20px 30px;
            margin: auto;
            background-color: #fff;
            position: relative;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            height: 70px;
            margin-bottom: 10px;
        }

        .title {
            font-size: 24px;
            font-weight: bold;
            color: #4f46e5;
        }

        .info {
            margin-top: 20px;
            line-height: 1.8;
            font-size: 16px;
        }

        .qr {
            text-align: center;
            margin-top: 30px;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 14px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            {{-- ✅ Logo --}}
            <img src="{{ public_path('logo.png') }}" alt="Logo" class="logo">
            <h1 class="title">🎟️ Ticket de réservation</h1>
            <p>{{ $reservation->evenement->titre }}</p>
        </div>

        <div class="info">
            <p><strong>Nom :</strong> {{ $reservation->nom_client }}</p>
            <p><strong>Email :</strong> {{ $reservation->email_client }}</p>
            <p><strong>Événement :</strong> {{ $reservation->evenement->titre }}</p>
            <p><strong>Date :</strong> {{ \Carbon\Carbon::parse($reservation->evenement->date)->format('d/m/Y') }}</p>
            <p><strong>Lieu :</strong> {{ $reservation->evenement->lieu }}</p>
            <p><strong>Billets réservés :</strong> {{ $reservation->nombre_de_billets }}</p>
            <p><strong>Total payé :</strong> {{ number_format($reservation->prix_total, 2) }} MAD</p>
        </div>

        {{-- ✅ QR Code --}}
        <div class="qr">
            <p><strong>Code QR de confirmation :</strong></p>
            {!! QrCode::size(120)->generate('Réservation n°' . $reservation->id . ' | ' . $reservation->email_client) !!}
        </div>

        <div class="footer">
            Merci pour votre réservation !<br>
            Veuillez présenter ce ticket à l'entrée de l'événement.
        </div>
    </div>
</body>
</html>
