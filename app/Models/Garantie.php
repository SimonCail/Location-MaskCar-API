<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Garantie extends Model
{
    protected $fillable = [
        'montant_garantie',
    ];

    protected $table = 'garanties';
    protected $primaryKey = 'id_garantie';

    public function locations()
    {
        return $this->hasMany(Location::class, 'id_garantie');
    }
}
