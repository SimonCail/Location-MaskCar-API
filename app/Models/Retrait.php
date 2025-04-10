<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retrait extends Model
{
    protected $fillable = [
        'date_retrait',
        'kilometrage',
        'niveau_essence',
        'etat_exterieur',
        'etat_interieur',
        'commentaire',
        'id_voiture',
        'id_location',
        'id_client',
    ];

    protected $table = 'retraits';
    protected $primaryKey = 'id_retrait';
}
