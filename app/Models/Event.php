<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    protected $fillable = [
'titre', 
'description', 
'lieu', // Lieu où se déroule l'événement
'date', // Date (ou datetime) de l'événement
'heure', // Heure de début (si séparée)
'prix', // Prix du billet
'places_disponibles', // Nombre de billets disponibles
'image', // Image ou affiche de l'événement
 'categorie_id', // Catégorie (concert, théâtre, etc.)
'statut', // actif/inactif ou publié/brouillon
'type_billet' // Nouveau champ ajouté


];
public function billets()
{
    return $this->hasMany(Billet::class);
}
public function categorie()
{
    return $this->belongsTo(Categorie::class);
}


}
