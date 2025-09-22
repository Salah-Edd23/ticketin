<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event; // <- Vérifie ici si c’est bien Event ou Evenement

class EventApiController extends Controller
{
    public function index()
    {
        // Retourne tous les événements au format JSON
        return response()->json(Event::all());
    }
}
