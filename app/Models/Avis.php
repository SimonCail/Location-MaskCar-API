<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $fillable = [
        'contenu',
        'note',
        'id_agence',
        'id_client',
    ];

    protected $table = 'avis';
    protected $primaryKey = 'id_avis';

    public function agence()
    {
        return $this->belongsTo(Agence::class, 'id_agence');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'id_client');
    }
}
