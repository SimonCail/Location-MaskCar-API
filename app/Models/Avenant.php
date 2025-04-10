<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Avenant extends Model
{
    use HasFactory;

    /**
     * Le nom de la table associée au modèle.
     *
     * @var string
     */
    protected $table = 'avenants';

    /**
     * La clé primaire associée à la table.
     *
     * @var string
     */
    protected $primaryKey = 'id_avenant';

    /**
     * Les attributs qui sont assignables en masse.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'detail_pénalité_avenant',
        'montant_a_payer_avenant',
        'type_document_infomation_avenant',
    ];

    /**
     * Obtenir les locations associées à cet avenant.
     */
    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'id_avenant');
    }
}
