<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Retour extends Model
{
    protected $fillable = [
        'date_retour',
        'kilometrage',
        'niveau_essence',
        'etat_exterieur',
        'etat_interieur',
        'commentaire',
        'id_voiture',
        'id_garantie',
        'id_client',
    ];

    protected $table = 'retours';
    protected $primaryKey = 'id_retour';
}
