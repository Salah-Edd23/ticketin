<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;
 protected $fillable = [
    'event_id',
    'client_id',
    'billet_id',
    'nom_client',
    'email_client',
    'nombre_de_billets',
    'type_billet',
    'prix_total',
    'status',
    'date_reservation',
];

 public function event()
    {
        return $this->belongsTo(Event::class);
    }
    public function billet()
{
    return $this->belongsTo(Billet::class);
}
}
