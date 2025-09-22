@component('mail::message')
# Merci pour votre réservation 🎟️

Bonjour {{ $reservation->nom_client }},

Votre réservation pour **{{ $reservation->event->titre }}** a été confirmée.

📅 Date : {{ \Carbon\Carbon::parse($reservation->event->date)->format('d/m/Y') }}  
📍 Lieu : {{ $reservation->event->lieu }}  
🎫 Nombre de billets : {{ $reservation->nombre_de_billets }}  

Votre ticket est en pièce jointe.

@component('mail::button', ['url' => route('clients.accueil')])
Retour au site
@endcomponent

Merci,<br>
{{ config('app.name') }}
@endcomponent
