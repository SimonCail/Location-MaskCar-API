<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Voiture extends Model
{
    protected $fillable= [
        'immatriculation',
        'marque',
        'modele',
        'kilometrage',
        'etat',
        'image',
        'id_agence',
        'id_categorie',
    ];

    protected $table = 'voitures';
    protected $primaryKey = 'id_voiture';
}
