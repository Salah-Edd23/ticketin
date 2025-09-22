<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Billet extends Model
{
    use HasFactory;
     protected $fillable = [ 'type_billet', 'prix', 'places_disponibles', 'statut'];

    public function event()
    {
        return $this->belongsTo(Event::class);
        
    }
}
