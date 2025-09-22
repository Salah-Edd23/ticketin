<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Client extends Authenticatable
{
    use HasFactory;
    protected $fillable = [
    'nom',
    'prenom',
    'cin',
    'email',
    'ville',
        'password' // ← bien inclure

];
 protected $hidden = [
        'password',
        'remember_token',
    ];
// Client.php
public function reservations()
{
    return $this->hasMany(\App\Models\Reservation::class);
}

}

