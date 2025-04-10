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
        'id_location',
        'id_client',
    ];

    protected $table = 'retours';
    protected $primaryKey = 'id_retour';

    public function voiture()
    {
        return $this->belongsTo(Voiture::class, 'id_voiture');
    }
    public function location()
    {
        return $this->belongsTo(Location::class, 'id_location');
    }
    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }
}
