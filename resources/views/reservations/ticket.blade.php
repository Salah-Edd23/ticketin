<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Reçu de réservation</title>
  <style>
    body {
      font-family: DejaVu Sans, sans-serif;
      font-size: 14px;
      color: #000;
      margin: 0;
      padding: 0;
    }
    .container {
      padding: 30px;
      max-width: 700px;
      margin: auto;
      border: 2px dashed #e11d48;
    }
    .title {
      text-align: center;
      color: #e11d48;
      font-size: 20px;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .section {
      margin-bottom: 20px;
    }
    .label {
      font-weight: bold;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }
    th, td {
      padding: 8px;
      border: 1px solid #ccc;
      text-align: left;
    }
    th {
      background-color: #e11d48;
      color: white;
    }
    .qr {
      text-align: center;
      margin-top: 30px;
    }
    .note {
      font-size: 12px;
      color: #555;
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="title">🎟️ Confirmation de réservation</div>

    <div class="section">
      <p><span class="label">Client :</span> {{ $reservation->nom_client }}</p>
      <p><span class="label">Email :</span> {{ $reservation->email_client }}</p>
      <p><span class="label">Événement :</span> {{ $reservation->event->titre }}</p>
      <p><span class="label">Lieu :</span> {{ $reservation->event->lieu }}</p>
      <p><span class="label">Date :</span> {{ \Carbon\Carbon::parse($reservation->event->date)->format('d/m/Y') }}</p>
    </div>

    <div class="section">
      <table>
        <thead>
          <tr>
            <th>Type de billet</th>
            <th>Quantité</th>
            <th>Prix unitaire</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>{{ ucfirst($reservation->type_billet) }}</td>
            <td>{{ $reservation->nombre_de_billets }}</td>
            <td>{{ number_format($reservation->prix_total / $reservation->nombre_de_billets, 2, ',', ' ') }} MAD</td>
            <td>{{ number_format($reservation->prix_total, 2, ',', ' ') }} MAD</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="qr">
      <img src="data:image/png;base64, {!! base64_encode(QrCode::format('png')->size(120)->generate("Réservation #{$reservation->id} - {$reservation->nom_client}")) !!}" alt="QR Code">
    </div>

    <div class="note">
      ⚠️ Veuillez présenter ce reçu aux guichets le jour de l'événement pour obtenir votre billet physique. Pièce d'identité obligatoire.
    </div>
  </div>
</body>
</html>
