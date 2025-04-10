<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = [
        'type_categorie',
        'description'
    ];

    protected $table = 'categories';
    protected $primaryKey = 'id_categorie';

    public function voitures()
    {
        return $this->hasMany(Voiture::class, 'id_categorie');
    }
}
