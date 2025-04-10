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
}
